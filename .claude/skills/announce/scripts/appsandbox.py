"""Run a released TablePro.app in a throwaway TABLEPRO_UI_TEST_SANDBOX.

Every store, the defaults suite and the keychain of a sandboxed run resolve inside the sandbox, so
the real TablePro data on the Mac is never read or written. capture.py and measure.py share this.
"""
import ctypes
import json
import os
import re
import shutil
import signal
import subprocess
import tarfile
import tempfile
import time
import uuid
from pathlib import Path

LIBPROC = ctypes.CDLL("/usr/lib/libSystem.B.dylib")
LAUNCH_DONE = re.compile(r"^\s+firstFramePresented\s+([0-9.]+)", re.M)
TABLE_LOAD_PREFIX = "tableload "


class Failure(Exception):
    pass


class RusageInfo(ctypes.Structure):
    _fields_ = [("uuid", ctypes.c_uint8 * 16)] + [(name, ctypes.c_uint64) for name in (
        "user_time", "system_time", "pkg_idle_wkups", "interrupt_wkups", "pageins", "wired_size",
        "resident_size", "phys_footprint", "proc_start_abstime", "proc_exit_abstime")]


def log(message):
    print(message, flush=True, file=__import__("sys").stderr)


def osascript(script):
    result = subprocess.run(["osascript", "-e", script], capture_output=True, text=True)
    if result.returncode != 0:
        raise Failure("osascript: %s" % result.stderr.strip())
    return result.stdout.strip()


def release_app(version, cache):
    target = Path(cache) / version / "TablePro.app"
    if target.is_dir():
        return target
    folder = target.parent
    folder.mkdir(parents=True, exist_ok=True)
    name = "TablePro-%s-arm64.tar.xz" % version
    subprocess.run(["gh", "release", "download", "v" + version, "-R", "TableProApp/TablePro",
                    "-p", name, "-D", str(folder), "--clobber"], check=True)
    with tarfile.open(folder / name) as archive:
        archive.extractall(folder, filter="tar")
    (folder / name).unlink()
    return target


def defaults_suite(sandbox):
    # PluginHostStorage.stableDigest: FNV-1a over the sandbox path.
    digest = 0xCBF29CE484222325
    for byte in str(sandbox).encode("utf-8"):
        digest = ((digest ^ byte) * 0x100000001B3) & 0xFFFFFFFFFFFFFFFF
    return "com.TablePro.uitest.%016x" % digest


def connection(spec):
    record = {
        "id": spec.get("id") or str(uuid.uuid4()).upper(),
        "name": spec["name"],
        "type": spec["type"],
        "host": spec.get("host", ""),
        "port": spec.get("port", 0),
        "database": spec.get("database", ""),
        "username": spec.get("user", os.environ.get("USER", "")),
        "sshEnabled": False, "sshHost": "", "sshUsername": "", "sshAuthMethod": "password",
        "sshPrivateKeyPath": "",
        "sortOrder": spec.get("sortOrder", 0),
        "safeModeLevel": spec.get("safeMode", "silent"),
    }
    fields = dict(spec.get("fields", {}))
    if spec.get("environment"):
        fields["environment"] = spec["environment"]
    if fields:
        record["additionalFields"] = fields
    return record


def tab(spec, quote='"'):
    if "table" in spec:
        table = spec["table"]
        return {"id": str(uuid.uuid4()).upper(), "title": table,
                "query": "SELECT * FROM %s%s%s;" % (quote, table, quote),
                "tabType": {"table": {}}, "tableName": table,
                "databaseName": spec.get("database", ""), "isView": False}
    return {"id": str(uuid.uuid4()).upper(), "title": spec.get("title", "Query 1"),
            "query": spec["sql"], "tabType": {"query": {}}, "tableName": None,
            "databaseName": spec.get("database", ""), "isView": False}


class Sandbox:

    def __init__(self, root, name, connections, defaults=None, startup="reopenLast"):
        self.path = Path(root) / name
        self.connections = connections
        self.defaults = defaults or {}
        self.startup = startup

    def build(self):
        if self.path.exists():
            shutil.rmtree(self.path)
        support = self.path / "TablePro"
        records, open_ids, shown = [], [], None
        for index, spec in enumerate(self.connections):
            record = connection(dict(spec, sortOrder=index))
            records.append(record)
            tabs = [tab(t, "`" if spec["type"] in ("MySQL", "MariaDB") else '"') for t in spec.get("tabs", [])]
            if tabs:
                selected = tabs[spec.get("selected", 0)]["id"]
                write_json(support / "TabState" / ("%s.json" % record["id"]), {"tabs": tabs, "selectedTabId": selected})
            if spec.get("open", True):
                open_ids.append(record["id"])
            if spec.get("shown"):
                shown = record["id"]
        write_json(support / "connections.json", records)
        write_json(support / "LastOpenConnections.json", open_ids)
        # The connection the window shows at launch (0.89 and later read it).
        write_json(support / "LastSession.json", {
            "connections": [{"id": i, "reconnects": True} for i in open_ids], "shownConnectionId": shown})
        (support / ".defaults-suite").touch()
        suite = defaults_suite(self.path)
        general = json.dumps({"startupBehavior": self.startup}).encode("utf-8").hex()
        subprocess.run(["defaults", "write", suite, "com.TablePro.settings.general", "-data", general], check=True)
        subprocess.run(["defaults", "write", suite, "com.TablePro.settings.didMigrateStartupToReopenLast",
                        "-bool", "true"], check=True)
        for key, value in self.defaults.items():
            data = json.dumps(value).encode("utf-8").hex()
            subprocess.run(["defaults", "write", suite, key, "-data", data], check=True)
        return self

    def remove(self):
        suite = defaults_suite(self.path)
        subprocess.run(["defaults", "delete", suite], capture_output=True)
        # `defaults delete` leaves an empty plist behind, one per sandbox.
        (Path.home() / "Library" / "Preferences" / ("%s.plist" % suite)).unlink(missing_ok=True)
        shutil.rmtree(self.path, ignore_errors=True)


class RunningApp:
    def __init__(self, app, sandbox, log_path, frame=None, appearance=None):
        self.app, self.sandbox, self.log_path = Path(app), sandbox, Path(log_path)
        self.frame, self.appearance = frame, appearance
        self.process = None

    def __enter__(self):
        environment = dict(os.environ)
        environment.update({
            "TABLEPRO_UI_TESTING": "1",
            "TABLEPRO_UI_TEST_SANDBOX": str(self.sandbox.path),
            "TABLEPRO_LAUNCH_TRACE": "1",
            "TABLEPRO_TAB_SWITCH_TRACE": "1",
            "TABLEPRO_TABLE_LOAD_TRACE": "1",
        })
        if self.frame:
            environment["TABLEPRO_SCREENSHOT_FRAME"] = "%dx%d" % tuple(self.frame)
        if self.appearance:
            environment["TABLEPRO_SCREENSHOT_APPEARANCE"] = self.appearance
        self.log_file = open(self.log_path, "w")
        self.process = subprocess.Popen(
            [str(self.app / "Contents" / "MacOS" / "TablePro"), "-AppleLanguages", "(en)", "-AppleLocale", "en_US"],
            env=environment, stdout=subprocess.DEVNULL, stderr=self.log_file)
        return self

    def __exit__(self, *exc):
        if self.process and self.process.poll() is None:
            self.process.send_signal(signal.SIGTERM)
            try:
                self.process.wait(timeout=10)
            except subprocess.TimeoutExpired:
                self.process.kill()
                self.process.wait()
        self.log_file.close()

    @property
    def pid(self):
        return self.process.pid

    def output(self):
        return self.log_path.read_text(errors="replace")

    def wait_for(self, describe, check, timeout=60):
        deadline = time.monotonic() + timeout
        while time.monotonic() < deadline:
            if self.process.poll() is not None:
                raise Failure("TablePro exited with %s while waiting for %s; log: %s"
                              % (self.process.returncode, describe, self.log_path))
            found = check()
            if found:
                return found
            time.sleep(0.1)
        raise Failure("timed out waiting for %s; log: %s" % (describe, self.log_path))

    def launched(self):
        return float(self.wait_for("the first frame", lambda: LAUNCH_DONE.search(self.output())).group(1))

    def table_loads(self):
        loads = []
        for line in self.output().splitlines():
            if line.startswith(TABLE_LOAD_PREFIX):
                try:
                    record = json.loads(line[len(TABLE_LOAD_PREFIX):])
                except ValueError:
                    continue
                if record.get("outcome") == "completed":
                    loads.append(record)
        return loads

    def footprint_mb(self):
        info = RusageInfo()
        if LIBPROC.proc_pid_rusage(self.pid, 0, ctypes.byref(info)) != 0:
            raise Failure("proc_pid_rusage failed for %d" % self.pid)
        return round(info.phys_footprint / 1048576.0, 1)

    def bring_forward(self):
        script = 'tell application "System Events" to set frontmost of (first process whose unix id is %d) to true'
        for _ in range(25):
            osascript(script % self.pid)
            time.sleep(0.2)
            front = osascript('tell application "System Events" to get unix id of first process whose frontmost is true')
            if front == str(self.pid):
                return
        raise Failure("TablePro did not come to the front; is the screen locked?")

    # Every keystroke re-checks the front process, or it lands in whatever the user brought forward.
    def keystroke(self, key, modifiers=()):
        self.bring_forward()
        using = " using {%s}" % ", ".join("%s down" % m for m in modifiers) if modifiers else ""
        action = "key code %d" % key if isinstance(key, int) else 'keystroke "%s"' % key
        osascript('tell application "System Events" to %s%s' % (action, using))

    def window_id(self):
        helper = Path(__file__).with_name("winid.swift")
        binary = Path(tempfile.gettempdir()) / "tablepro-winid"
        if not binary.exists() or binary.stat().st_mtime < helper.stat().st_mtime:
            subprocess.run(["swiftc", "-O", str(helper), "-o", str(binary)], check=True, capture_output=True)
        result = subprocess.run([str(binary), str(self.pid)], capture_output=True, text=True)
        if result.returncode != 0:
            raise Failure("no on-screen window for pid %d" % self.pid)
        return result.stdout.strip()

    def capture(self, path):
        # A window that is not key draws gray traffic lights and a dimmed selection: raise it right before the shot.
        self.bring_forward()
        try:
            osascript('tell application "System Events" to tell (first process whose unix id is %d) '
                      'to perform action "AXRaise" of window 1' % self.pid)
        except Failure:
            pass
        time.sleep(0.8)
        # -o leaves the shadow out: the site draws its own. The file keeps the window's rounded corners as alpha.
        subprocess.run(["screencapture", "-x", "-o", "-l", self.window_id(), str(path)], check=True)
        return path


def write_json(path, value):
    path.parent.mkdir(parents=True, exist_ok=True)
    path.write_text(json.dumps(value, sort_keys=True))


def require_accessibility():
    try:
        osascript('tell application "System Events" to get name of first process')
    except Failure as error:
        raise Failure("this terminal needs Accessibility and Automation permission: %s" % error)
