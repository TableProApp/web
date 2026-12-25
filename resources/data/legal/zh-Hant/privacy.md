---
title: 隱私政策
description: TablePro 收集的資料、用途、接收方、儲存時間，以及您的選擇和權利。
updatedAt: "2026-12-25"
---

本政策涵蓋 Mac、Windows、Linux、iPhone 和 iPad 上的 TablePro；tablepro.app；docs.tablepro.app；以及帳戶、購買、支援和郵件訂閱服務。[技術清單](https://docs.tablepro.app/account/privacy)列出欄位、端點和控制選項。App原始碼位於[公開倉庫]({github})。TablePro 帳戶也是 OSMates 的帳戶，因此本政策也涵蓋 OSMates 傳送到帳戶的內容和 OSMates 的購買。OSMates 的 App 和網站適用 [OSMates 隱私政策](https://osmates.com/privacy)。

## 概要 {#summary}

普通查詢和結果在您的裝置與資料庫之間傳輸。使用資料不含 SQL、結果行或憑據。您選擇用 TablePro Sync 同步或釋出到 Team Library 的內容則不同：它儲存在我們的伺服器上，如果您使用組織的伺服器，則儲存在該伺服器上。TablePro Sync 的內容以端到端加密方式傳送到那裡，我們無法讀取；我們仍能看到中繼資料，例如您同步的每種項目數量、大致大小以及變更時間。Team Library 的內容仍可由我們讀取，但其密碼除外，密碼以端到端加密方式傳送。您傳送給支援或與 AI 及外部工具共享的內容會到達相應接收方。

Mac、Windows 和 Linux 預設開啟使用資料，可關閉。Windows 0.1.1 及更早版本不傳送使用資料。已發布的 iPhone 和 iPad App只在您同意後傳送報告。直接傳送的分析資料可關聯帳戶和購買記錄。關閉不會停止帳戶請求或伺服器分析。

網站統計訪問並在每頁載入 Crisp。Google Analytics Cookie 需要您的選擇。郵件訂閱測量開啟和點選。刪除帳戶仍會留下部分記錄，包括 PostHog 和 Crisp 中的資料。請閱讀[儲存期限](#retention)和[權利](#rights)。[控制者](#controller)也接受無帳戶的隱私請求。

一個 TablePro 帳戶同時用於 TablePro 和 OSMates。兩款產品的帳戶資料位於同一個資料庫，伺服器事件註明所屬產品，匯出和刪除涵蓋兩款產品。參閱[兩款產品共用一個帳戶](#osmates)。

<span id="contact"></span>

## 負責方 {#controller}

{publisherName} 是位於{publisherCountry}的獨立開發者，也是本政策所述個人資料的控制者。聯絡 [{email}](mailto:{email})。我們沒有資料保護官。對於團隊，我們作為控制者管理帳戶、邀請和服務記錄。Team Library 釋出內容按團隊指示處理；團隊決定釋出什麼及誰能訪問。{publisherName} 也開發 OSMates，是 TablePro 帳戶中 OSMates 資料的控制者。對於 OSMates 團隊的 Mac 報告，團隊是控制者，我們是其處理者，詳見[傳送給 OSMates 團隊的 Mac 報告](#osmates-team-macs)。

<span id="lawful-basis"></span>

## 收集的資料和目的 {#data-use}

對於歐洲經濟區和英國，各目的列明法律依據：合同（第 6(1)(b) 條）、合法利益（6(1)(f)）、同意（6(1)(a)）或法定義務（6(1)(c)）。我們不做產生法律或類似重大影響的自動決策。

<span id="mac-account"></span>

### 帳戶和裝置 {#account}

免費本地使用無需帳戶。帳戶服務需要電子郵箱。我們儲存姓名、語言、登入方式、授權、訂單、裝置、團隊角色及席位。Mac、Windows 和 Linux 裝置註冊傳送機器標識、裝置名、平臺及App/系統版本。裝置名可能包含您的姓名。此流程與使用資料分開。目的和依據是按合同提供帳戶與套餐。

登入使用郵件連結和驗證碼、通行金鑰或 Apple、GitHub、Google。通行金鑰記錄包括公鑰、名稱、同步狀態和使用日期。身份提供方給出 ID 和已驗證郵箱；Apple 還可能提供姓名。Apple 令牌加密儲存，在解綁或刪除帳戶時撤銷。帳戶變更記錄附帶 IP 和使用者代理。合法利益是保護帳戶及調查濫用。

[帳戶門戶]({account})提供資料及登入方式修改、裝置管理、JSON 匯出和帳戶刪除。擁有含其他成員的團隊時不能刪除帳戶。匯出和刪除涵蓋 TablePro 和 OSMates：匯出為每個授權、裝置和席位標註所屬產品，刪除前門戶會列出帳戶擁有的每款產品。刪除會取消兩款產品的所有有效訂閱，不退款。[儲存期限](#retention)說明保留內容。

### TablePro 和 OSMates 共用一個帳戶 {#osmates}

TablePro 帳戶是 TablePro 和 OSMates 共用的一個帳戶，執行在同一台伺服器上。兩款產品的帳戶資料位於同一個資料庫。個人資料、登入方式和團隊成員關係由兩者共用；授權、訂單、裝置和席位各屬於一款產品，一款產品的席位不是另一款產品的席位。Team Library、面向學生與教師的 Pro 以及郵件訂閱僅屬於 TablePro。

在 OSMates 中登入會按[帳戶和裝置](#account)所述註冊該 Mac，使用由其硬體 UUID 衍生的識別碼，從不傳送 UUID 本身。之後 Mac 以簽章的使用權憑證接收其 OSMates 授權。無網路的 Mac 使用為其識別碼產生的啟用檔案啟用，檔案包含您的帳戶 ID 和該 Mac 的授權；我們保存每個檔案的記錄。AWS KMS 為 OSMates 的使用權憑證和啟用檔案簽章，因此會收到其內容。

OSMates 以前位於 account.osmates.com 的帳戶服務中的帳戶按以下規則遷入 TablePro 帳戶。郵箱與某個 TablePro 帳戶的郵箱相同且雙方均已驗證的帳戶會合併到該帳戶。沒有匹配的帳戶作為獨立帳戶遷入。若只有未驗證的地址或已連結的登入方式相同，我們會手動將其合併到該帳戶，或不遷移它；未遷移的帳戶隨舊資料庫一起刪除。我們將以前的帳戶 ID 與帳戶關聯保存，以便支援時查找，包括透過遷移前簽發的啟用檔案查找。為 osmates.com 建立的通行金鑰不會遷移；請在門戶中新建。遷移和合併帳戶基於我們讓每人保留一個帳戶及其授權和裝置的合法利益；您可透過[權利](#rights)提出反對。

### 傳送給 OSMates 團隊的 Mac 報告 {#osmates-team-macs}

OSMates 團隊的所有者和管理員可以開啟團隊 Mac 的每日報告。只有當 Mac 執行官方 OSMates 應用程式並以在該團隊擁有席位的帳戶登入、組織的設定描述檔在該 Mac 上指定該團隊，且所有者或管理員已在入口網站的團隊 Macs 頁面核准該 Mac 時，它才會傳送報告。在此之前，Mac 只會提出申請，團隊可看到其裝置名稱及成員的姓名或郵箱。

報告包含：應用程式的版本、通道和版本類型；Mac 的型號、macOS 版本、記憶體、可用空間，以及登入金鑰是否位於 Secure Enclave；每項生效的託管設定，按名稱附其值的 SHA-256 雜湊；最近一次每日審計匯出的日期和結果；臨時虛擬機的數量；以及最多 256 台其他虛擬機各自的不透明 ID、系統與版本、建立來源、網路、資料夾共享、剪貼簿和沙盒設定，以及處理器、記憶體和磁碟大小。報告不含虛擬機名稱、裝置名稱、檔案路徑、虛擬機內部內容或使用情況。[OSMates 的清單](https://osmates.com/privacy/macs)列出每個欄位。

對於這些報告，由團隊決定收集什麼以及用途，因此團隊是控制者，我們是其處理者。我們將報告儲存在 OVH 伺服器上，按團隊指示向團隊所有者和管理員展示，不作他用。報告絕不會傳送到 PostHog 或 Crisp，也不會透過郵件傳送，並作為團隊的記錄不包含在帳戶匯出中。團隊審計事件記錄 Mac 申請、獲准或退出的時間，但不含報告內容。報告何時刪除見[儲存期限](#retention)。

### 購買 {#purchases}

{merchant}（Polar Software, Inc.）是 merchant of record 和轉售商，按自己的條款收集姓名、郵箱、賬單地址及付款資訊，處理付款、稅務、收據和爭議。我們從不接收完整銀行卡資訊。{merchant} 銷售 TablePro 和 OSMates。它為兩款產品按每個帳戶和每個團隊各保存一筆客戶記錄，其客戶門戶顯示兩款產品的訂單。

我們為結賬、稅務和幣種傳送購買內容、語言、訪問來源及 IP。我們接收買方及賬單詳情、金額、訂單/訂閱 ID、續訂、取消和退款。訂單保留郵箱、賬單國家、金額及來源歸因。未登入購買會在必要時為該郵箱建立未驗證帳戶。取消原因和評論傳送至 {merchant} 並隨訂閱儲存。處理履行購買合同；稅務及會計記錄履行法定義務。缺少必要資訊無法結賬。在 [{merchant} 門戶]({portal})管理賬單；參閱[條款](/zh-Hant/terms)和[退款](/zh-Hant/refund-policy)。購買 OSMates 需要已登入的帳戶；適用 OSMates 的[條款](https://osmates.com/terms)和[退款政策](https://osmates.com/refund)。

### 面向學生與教師的 Pro {#education}

申請面向學生與教師的 Pro 時，我們會詢問您的年齡層（未滿 13 歲、13 至 15 歲、16 至 17 歲，或 18 歲以上），未滿 18 歲時還會詢問您的父母或監護人是否同意。我們只儲存年齡層和該回答，從不儲存出生日期，並拒絕未滿 13 歲者。我們將您帳戶的電子郵件地址與公開的學校網域清單比對，向該地址寄送確認碼，並在授權上記錄符合資格的學校網域。PostHog 接收該網域，從不接收您的電子郵件地址。

如果無法以這種方式確認您的地址，年滿 16 歲後可提交學校文件。我們儲存您的角色（學生或教師）、全名、學校名稱和網站、僅以無法還原的帶金鑰雜湊形式儲存的學號、文件或您的教職員頁面連結、Cloudflare 為該請求回報的國家，以及您同意的時間和同意文字版本。我們應您的請求，在核發授權前使用這些資訊判斷您是否符合資格；依據是您在訂立合同前要求採取的步驟（第 6(1)(b) 條），您也會在表單中表示同意。為防止濫用，我們會將文件指紋和學號雜湊與其他帳戶的申請比對。

文件存放在一個不做備份的專用 Cloudflare R2 儲存桶中，等待我們作出決定，並在決定時刪除；如無人審核，則在 14 天後刪除。文件從不進入我們的資料庫、日誌、郵件或備份。請勿傳送身分證、護照或銀行卡；如收到此類文件，我們會拒絕並立即刪除。決定記錄見[儲存期限](#retention)。

### 團隊和共享內容 {#library}

邀請人提供郵箱、角色及席位選擇。所有者和管理員檢視成員姓名/郵箱、邀請及團隊變更，包括受邀地址，但看不到審計 IP 或瀏覽器。成員檢視團隊、套餐、席位數及自己的角色。我們按合同使用這些記錄提供團隊服務。

在 Mac 和 Windows 釋出到 Team Library 會把連線設定和已儲存查詢上傳伺服器，供有許可權成員使用。設定包括主機、埠、資料庫、使用者名稱、SSH/SSL、啟動命令、Tunnel Command 和 AI 設定。查詢包括名稱、SQL、關鍵詞和資料夾。我們可以讀取這些內容。連線的密碼、SSH 密碼和 TOTP 金鑰使用團隊金鑰端到端加密後傳送，所有者或管理員確認成員後，該成員才會取得團隊金鑰；我們以密文形式儲存它們。只有在團隊同步密碼時才會傳送這些內容，關閉該選項會從我們的伺服器刪除團隊已儲存的密碼。金鑰密碼短語留在您的電腦上。SQL 或其他自由文字中輸入的秘密不會被刪除，仍可讀取。庫顯示最後修改者。成員還能看到其他成員的金鑰何時變更，以及誰確認了誰。退出團隊不會自動清除共享內容。參閱[刪除時間](#retention)。Team Catalog 則寫入您選擇的共享資料夾。

### TablePro Sync {#sync}

TablePro Sync 在您於 Mac 或 Windows App 中選擇開啟前保持關閉，需要 Pro、Team 席位或您組織伺服器上的席位。它將您同步的內容傳送到我們的伺服器；如果您登入了組織的伺服器，則傳送到該伺服器。該組織營運其伺服器，並決定資料在那裡保存多久；本節說明的是我們的伺服器。

它同步連線、分組和標籤、專案、SSH 配置和認證設定檔、已儲存查詢及其資料夾、喜好項目、資料表資料夾、設定和查詢歷史。您標記為 Local only 的連線留在裝置上。除非您關閉，密碼也會同步：包括連線、SSH 和認證設定檔的密碼、金鑰密碼短語和 TOTP 金鑰。

TablePro Sync 同步的所有內容都在您的裝置上進行端到端加密，所用金鑰由您已批准的裝置持有，並可用您的復原金鑰還原：包括連線及其主機、使用者名稱和檔案路徑、設定檔、已儲存查詢及其 SQL、設定、喜好項目、密碼和其他秘密，以及查詢歷史。我們以密文形式、在不指明任何內容的 ID 下儲存這些內容，無法讀取。0.89.0-beta.6 之前的測試版會以可讀形式傳送這些項目（密碼和歷史除外）；我們已從伺服器刪除這些副本，但[備份](#retention)中可能仍有保留。為執行服務，我們仍能看到以下資訊。誰和何時：您的帳戶、團隊成員身分和角色；您的裝置及其名稱、平臺和 App 版本；每次同步的時間和 IP 位址；裝置批准請求及其平臺和時間，以及待處理的金鑰重置及其取消；將每個請求關聯到裝置的金鑰指紋；以及最後變更每筆記錄的帳戶和裝置。金鑰：您的公鑰及其變更時間，例如移除裝置、復原帳戶、更換復原金鑰或重置時；您金鑰的每個版本保留哪些裝置；以及在團隊中誰在何時確認了誰、誰更換了每個團隊金鑰。資料的形態：每個項目的類型，即每種項目的數量和每個項目的變更時間；哪些項目含有哪類秘密，例如哪些連線有密碼，以及每個秘密屬於哪個項目；每個項目、秘密和歷史條目的金鑰版本和大致大小；以及您的歷史條目數量、大小和傳送時間。歷史條目的 ID 是隨機的並分批傳送，因此不會顯示您執行查詢的時間。已登入但尚未批准的工作階段也能讀取相同的金鑰資訊。伺服器日誌記錄每個請求的 IP 位址和使用者代理；批准裝置或重置金鑰等關鍵操作會連同這些資訊記錄在您帳戶的審計事件中。

目的和依據是按合同提供您選擇的同步服務。已同步資料會保留至您刪除它、重置金鑰或刪除帳戶為止，套餐結束後也是如此；參閱[儲存期限](#retention)。門戶中的帳戶匯出不包含已同步資料；這些資料由您的裝置保存。

### 使用和服務分析 {#analytics}

我們的合法利益是瞭解使用、修復問題及統計購買。Mac、Windows 和 Linux 傳送[App](#apps)中所述資料。伺服器也向 PostHog 傳送登入、購買、裝置和團隊事件，含帳戶 ID，不含姓名/郵箱。這些 ID 將App使用與服務活動關聯。伺服器事件涵蓋 TablePro 和 OSMates：關於某款產品的事件會註明該產品，同時使用兩款產品的帳戶在 PostHog 中是同一個人。開關停止App事件，不停止必要帳戶請求或伺服器事件。透過[權利](#rights)提出反對或刪除要求。

### 訂閱郵件和電子郵件 {#newsletter}

Amazon SES 傳送驗證碼、邀請、帳戶通知和訂閱郵件。登入、帳戶和授權郵件涵蓋 TablePro 和 OSMates；訂閱郵件僅屬於 TablePro。服務郵件履行您請求的服務。新郵件訂閱需確認並基於同意。我們儲存地址、語言、註冊/確認時間、IP、使用者代理、註冊頁面及同意文字版本。

每封訂閱郵件透過圖片和 `links.news.tablepro.app` 測量每位收件人的開啟及點選。Amazon SES 接收時間、連結、IP 和使用者代理，再傳給伺服器統計。遮蔽圖片停止開啟測量，不停止點選測量。退訂及郵件連結不被跟蹤。沒有單獨的測量開關。透過郵件或郵件App的一鍵退訂停止接收；之後不發確認郵件。重新訂閱需確認。永久退信及垃圾郵件投訴會停止傳送。透過[聯絡](#controller)要求刪除地址。

舊伺服器名單中所有未退訂地址均已遷移，無論是否確認，包括買家、授權持有人和 beta 註冊者。已退訂地址保持退訂；退信/投訴地址進入抑制名單。參閱[儲存期限](#retention)。

### 支援 {#support}

您傳送的訊息、附件及診斷會到達我們和所用支援服務，其中可能包含您附上的資料庫內容或秘密。網站/門戶載入聊天時，Crisp 接收 IP、瀏覽器及瀏覽頁面。開始對話後保留 IP。我們提供頁面語言；門戶已登入時還提供帳戶郵箱和 ID。在門戶中，聊天還會帶上頁面所屬產品：TablePro 或 OSMates。每頁載入聊天基於提供支援的合法利益。您發起的對話基於同意。

## 您的App {#apps}

| App和版本 | 使用資料 | 控制 |
| --- | --- | --- |
| Mac 0.86.0，從 0.86.0-beta.1 起 | 直接發往 PostHog；預設開啟 | Settings > General > Privacy |
| Windows 0.1.1 及更早版本 | App 不傳送 | 無需設定 |
| Windows 0.1.1 之後的版本 | 直接到 PostHog；預設開啟 | Settings > General > Privacy |
| Linux 從 0.1.0-beta.1 起 | 直接發往 PostHog；預設開啟 | Preferences > General > Privacy |
| 已發布的 iPhone 和 iPad | 經伺服器報告；同意前關閉 | Settings > Privacy |

<span id="mac-local"></span>

### 裝置上的資料 {#local-data}

本地日誌和標籤頁留在裝置。連線列表和查詢歷史也留在裝置，除非您開啟 [TablePro Sync](#sync) 或選擇共享功能；TablePro Sync 以端到端加密方式傳送它們。資料庫流量發往所選伺服器。密碼使用平臺憑據儲存；TablePro Sync 和 Team Library 也會以端到端加密方式傳送密碼。Mac 引用磁碟原位置的 SSH 金鑰。使用分析不含主機名、使用者名稱、SQL、行或憑據。TablePro Sync、Team Library、[整合](#integrations)和支援有本文說明的例外。

### Mac {#mac-app}

以下直接分析和帳戶行為從 0.86.0 開始，包括 0.86.0-beta.1。登入會註冊 Mac 並獲取套餐。帳戶令牌留在該 Mac 鑰匙圈，絕不透過 iCloud Keychain 同步。已有授權金鑰換成登入後在本地刪除。

#### Mac 使用資料 {#mac-usage-report}

預設開啟，傳送首個事件前不會詢問。在 **設定 > 一般 > 隱私 (Settings > General > Privacy)** 關閉 **分享使用資料 (Share usage data)**。關閉狀態啟動不會執行 PostHog 庫。不傳送自動崩潰報告；PostHog 崩潰捕獲被禁用。

事件涵蓋每日使用及開啟連線的型別/數量、首次嘗試連線、成功連線及首次執行查詢（按資料庫型別）、付費功能限制及原因、升級點選、登入方式/退出，以及授權購買提示的展示和回答。PostHog 新增裝置、螢幕、網路、會話、App和系統資訊，並接收 IP 推算大致位置。登入前使用隨機安裝 ID，不建個人檔案。登入後使用帳戶 ID，檔案含版本、架構、語言及推算位置。退出生成新隨機 ID。參閱[欄位和端點](https://docs.tablepro.app/account/usage-data)。

#### 更新和外掛 {#mac-updates}

App透過 updates.tablepro.app 從 GitHub 獲取更新源和外掛目錄。下載及下載計數也訪問 GitHub。請求帶 IP 和使用者代理。在 **設定 > 一般 > 軟體更新 (Settings > General > Software Update)** 關閉 **自動檢查更新 (Automatically check for updates)** 可停止自動檢查。外掛目錄沒有關閉選項。[技術說明](https://docs.tablepro.app/account/usage-data#older-versions)也列出舊版本更新源。

#### 較早的 Mac 版本 {#mac-license}

0.86.0 前，同一預設開啟的開關控制傳送至伺服器的報告。包含機器 ID 雜湊、系統/App詳情、連線型別/數量、授權狀態、首次嘗試及成功日期。更新設定會傳送，但伺服器丟棄。當前伺服器附 Cloudflare 國家資訊轉發 PostHog，不帶 IP 或授權金鑰，不建立個人檔案。機器 ID 可關聯帳戶裝置。目前不儲存專門的心跳歷史，但任務、日誌、備份和舊檔案可能保留資料。參閱[儲存期限](#retention)。

舊版僅在輸入金鑰後訪問授權服務。檢查傳送金鑰、機器 ID、Mac 名及版本。裝置記錄屬於帳戶；啟用/停用審計附 IP 和使用者代理。[技術清單](https://docs.tablepro.app/account/usage-data#older-versions)列出欄位與時間。

### Windows {#windows-app}

登入按[帳戶](#account)所述註冊電腦，標識由 Windows 機器 ID 衍生，絕不傳送該 ID 本身。密碼和您的登入資訊留在 Windows 認證管理員中。當機後，App 將報告儲存在您的電腦上，並詢問是否檢視。App 絕不傳送該報告。

使用 AI 時，App 從 updates.tablepro.app 取得 AI 模型清單。0.1.0 版還會在啟動時以及每天一次向該位址請求更新檔案。這些請求帶有您的 IP 位址。

App 及其更新來自 Microsoft Store，適用 [Microsoft 隱私權聲明](https://privacy.microsoft.com/privacystatement)。Microsoft 向身為發行者的我們提供以下報告：安裝情況，包括其掌握的國家/地區、年齡層和性別，以及引向我們 Store 頁面的連結的推廣代碼；使用情況，例如活躍裝置、工作階段和解除安裝；當機情況，包括裝置型號和 Windows 組建，有時還有堆疊追蹤或診斷檔案。您裝置的隱私權設定可能會限制當機資料。我們查閱這些報告是基於瞭解使用和修復問題的合法利益。報告的保留時間由 Microsoft 決定。

#### Windows 使用資料 {#windows-usage-data}

0.1.1 之後的版本預設開啟；0.1.1 及更早版本不傳送。首次啟動會傳送資料的版本時，App 顯示一條提示列說明此事，直到您關閉它。在 **Settings > General > Privacy** 關閉 **Share usage data**。您的組織也可以將其關閉。

事件直接到 PostHog EU，涵蓋每日使用及開啟連線的類型/數量、首次嘗試連線、成功連線及首次執行查詢（按資料庫類型）、付費功能限制及原因、升級點選、登入方式/退出，以及授權購買提示的展示和回答。附安裝或帳戶 ID，以及 App 和 Windows 版本。PostHog 接收 IP 並推算大致位置。登入前使用隨機安裝 ID，不建個人檔案。登入後使用帳戶 ID，檔案含版本、架構、顯示語言及推算位置，並關聯使用和購買。退出生成新隨機 ID。公司伺服器上的帳戶絕不傳送。事件不含主機名、SQL、行或憑據。參閱[欄位和端點](https://docs.tablepro.app/account/usage-data)。

關閉停止新傳送，已在途請求可能完成。不會清除舊事件或停止帳戶請求/伺服器分析。參閱[儲存期限](#retention)和[權利](#rights)。

### iPhone 和 iPad {#ios-app}

已發布App在首次啟動或 **設定 > 隱私權 (Settings > Privacy)** 啟用 **分享使用資料 (Share Usage Data)** 前不傳送使用報告。依據為同意。每日報告經伺服器向 PostHog 轉發，不含 IP，附 Cloudflare 國家且無個人檔案。包含 Apple 裝置標識雜湊、平臺、版本、架構、語言、連線型別/數量及首次嘗試、成功和首次執行查詢的日期。始終報告無授權；無更新設定。App不檢查帳戶、授權、更新或外掛。

資料庫/SSH、可選 iCloud 及 SQL Server 的 Microsoft Entra 登入會向相應服務發資料。密碼和貼上的 SSH 金鑰在鑰匙圈；證書和歷史在裝置。連線加入本地 Spotlight 索引。執行中查詢的 Live Activity 可在鎖定畫面顯示 SQL，除非開啟 Hide Query。另有 Apple 的 Share With App Developers 設定，可透過 App Store Connect 向我們提供崩潰報告及統計。App本身無崩潰報告器或第三方分析庫。參閱 [iOS](https://docs.tablepro.app/ios/security)。

### Linux {#linux-app}

從 0.1.0-beta.1 起，登入按[帳戶](#account)所述註冊裝置。秘密使用桌面金鑰環。包管理器更新遵循所選分發方設定。App不自動上傳崩潰報告。

#### Linux 使用資料 {#linux-usage-data}

從 0.1.0-beta.1 預設開啟。在 Preferences > General > Privacy 關閉 Share usage data。事件直接到 PostHog EU：每日使用及連線型別/數量、首次嘗試/成功及按型別的首次查詢、登入/退出、升級點選、授權提示展示及 Buy 回答。附安裝/帳戶 ID、版本、架構、介面語言及 SDK 中繼資料。PostHog 接收 IP 並推算位置。登入前隨機 ID，無個人檔案；之後帳戶檔案關聯使用和購買。退出重置 ID。事件不含主機名、SQL、行或憑據。裝置註冊另外包含主機名。

關閉停止新傳送，已在途請求可能完成。不會清除舊事件或停止帳戶請求/伺服器分析。參閱[儲存期限](#retention)、[權利](#rights)及[技術清單](https://docs.tablepro.app/account/usage-data)。

<span id="mac-third-parties"></span>

## 您選擇的服務 {#integrations}

資料庫、SSH 和代理提供方直接接收您要求的流量。配置後的連線登入服務接收認證請求。Apple Maps 提供地圖圖塊；DuckDB 提供查詢用擴充套件。下載的連線/AI 輔助程式訪問其提供方。各自條款適用。

### iCloud 和 Handoff {#icloud}

可選 iCloud Sync 將連線、分組、標籤、設定、查詢及 SSH 配置存入私人 CloudKit。 在 Mac 上，還會同步資料表和資料庫的喜好項目與資料夾，以及認證設定檔的名稱、使用者名稱和密碼模式，不含設定檔中的密碼。Apple 託管，我們無法讀取。密碼同步單獨控制，預設關閉，使用端到端加密 iCloud Keychain。Mac 上也適用於寫入同一儲存的其他秘密，如 AI 金鑰及舊授權金鑰。帳戶令牌從不同步。Mac 需 Pro 或 Team；iOS 免費。Handoff 在 Apple 裝置間傳連線 ID 和表名，無表時傳連線名/主機，不傳憑據。參閱[控制](https://docs.tablepro.app/account/sync)。

### AI 和外部工具 {#ai-tools}

AI 請求直接發往所選提供方或本地模型，可能包含提示、結構、SQL 和對話。附加網格結果行預設關閉。獲准的 AI 查詢工具返回的結果也進入對話並傳送至提供方，不受附加開關限制。GitHub Copilot 從 npm 下載輔助程式，初始開啟向 GitHub 傳送遙測資料 (Send telemetry to GitHub)。

MCP 預設關閉，禁用時無法啟動，包括橋接和配對請求。啟用後，已認證客戶端可按授權請求資料。AI 客戶端可將結果發至自己的服務。外部 MCP 伺服器接收已批准的工具引數。參閱 [AI/MCP 控制](https://docs.tablepro.app/account/privacy#ai)。

## 網站和瀏覽器儲存 {#website}

伺服器及 Cloudflare 接收 IP、使用者代理和頁面請求。Cloudflare Web Analytics 統計瀏覽、來源、載入時間、瀏覽器/系統/裝置類別及國家，不使用瀏覽器儲存或指紋。合法利益是瞭解和維護網站。

Google Analytics 以 Consent Mode 載入。在 Allow 前傳送無 Cookie、無已存裝置 ID 的頁面訊號。同意後啟用 Cookie 及訪問、下載、結賬測量。廣告儲存、個性化及廣告使用者資料始終拒絕。Google 表示 GA4 不儲存 IP。

Crisp 在網站/門戶每頁載入，見[支援](#support)。指向或 Tab 到 Buy 會從 jsDelivr 載入 {merchant} 指令碼，向其提供 IP/瀏覽器；點選才開啟結賬。開始訂閱表單會載入 Turnstile 防濫用，依據合法利益。國家查詢和時區用於語言/地區優惠建議，依據合法利益；請求無 Cookie，頁面不儲存回答。

首次訪問建立 `tablepro:attribution`，儲存 90 天：標籤/來源、著陸頁和日期。結賬時伺服器將來源作為中繼資料傳給 {merchant}，隨訂單儲存，並隨結賬/付款事件發給 PostHog。著陸頁和日期不保留。依據是衡量購買來源的合法利益。公開訂閱、結賬和優惠請求省略憑據，不設門戶 Cookie。門戶無分析指令碼，但伺服器傳送服務事件。

### 文件網站 {#docs}

Mintlify 託管 docs.tablepro.app，每次請求頁面時會收到 IP 和瀏覽器資訊。GitHub 星標數也會向 GitHub 傳送同樣的資訊。我們用歐盟的 PostHog 統計文件造訪量。它在文件中不設定 Cookie，也不在您的瀏覽器中儲存 ID。IP 和瀏覽器資訊用於區分同一天內的造訪。我們的合法利益是了解哪些頁面有人使用。

### Cookie 和儲存 {#cookies}

Cloudflare Web Analytics 不在瀏覽器儲存內容。公開頁面不設第一方 Cookie。以下儲存期限與提供方保留期不同。必要儲存維持登入或選擇；同意和合法利益用途列在此處。

| 名稱/服務 | 目的與觸發 | 期限與控制 |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | 同意後的 Google Analytics | 最長 2 年；拒絕即刪除 |
| `tablepro:analytics-consent` | 必要的選擇記錄，網站/文件各自儲存 | 直到清除 |
| `tablepro:attribution` | 隨結賬傳送首次來源；合法利益 | 90 天 |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | 外觀、所選/忽略語言、已關閉促銷、所選 Linux 安裝方式；合法利益 | 直到清除；門戶主題獨立 |
| `mintlify_anonymous_id` | 文件訪客 ID，在該處同意後 | 直到清除或拒絕 |
| `crisp-client/` Cookie | 每頁載入後的聊天延續；合法利益 | 6 個月，返回續期 |
| `__Host-tp_session` | 必要門戶登入 | 登入後 30 天；登入過程最多 10 分鐘；退出刪除 |
| `locale`, `context`, `sign-in-return-to` | 門戶語言、Personal/團隊檢視、返回頁；合法利益 | 前兩項直到清除；返回頁 15 分鐘 |

在頁尾 Cookie settings 或此處更改分析同意：

<cookie-settings></cookie-settings>

## 接收方 {#sharing}

| 接收方 | 資料與目的 |
| --- | --- |
| [OVH]({ovhPrivacy}) | 伺服器、服務記錄、TablePro Sync 資料和 OSMates 團隊 Mac 報告託管 |
| [Cloudflare]({cloudflarePrivacy}) | DNS/代理、R2/備份、待審核的學校文件、Turnstile、Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Amazon SES 郵件、投遞及互動；CloudFront 連結、SNS/SQS 事件；KMS 為 OSMates 使用權憑證和啟用檔案簽章 |
| [PostHog EU]({posthogPrivacy}) | App/伺服器/文件分析；帳戶 ID，無姓名/郵箱；直接請求含 IP；伺服器事件註明 TablePro 或 OSMates |
| [{merchant}]({merchantPrivacy}) | 獨立 merchant of record；結賬、賬單及購買；銷售 TablePro 和 OSMates |
| [Crisp]({crispPrivacy}) | 聊天、瀏覽器/頁面及已登入帳戶身份；門戶聊天所屬產品 |
| [Google]({googlePrivacy}) | 網站分析；所選帳戶登入 |
| [Mintlify]({mintlifyPrivacy}) | 文件託管 |
| [GitHub]({githubPrivacy}) | 下載、更新、外掛、星標、公開 issue 和可選登入 |
| [Apple]({applePrivacy}) | 可選登入；App/整合所述服務及診斷 |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | App 部分所述的 Microsoft Store 安裝、更新、使用報告及診斷 |
| [jsDelivr]({jsdelivrPrivacy}) | 結賬指令碼請求含 IP/瀏覽器 |

團隊成員按角色接收共享內容及帳戶詳情。整合接收您指定傳送的資料。我們不出售個人資料或為廣告共享。其他披露僅在法律要求時進行。提供方自己的政策也適用。

## 處理地點 {#transfers}

OVH 伺服器和 Amazon SES 在新加坡（SES 為 `ap-southeast-1`）。為 OSMates 使用權憑證簽章的 AWS KMS 金鑰也在新加坡。PostHog 在歐盟。Crisp 總部在法國。{publisherName} 從越南運營。美國提供方，包括 {merchant}、Google、GitHub、Cloudflare、Amazon Web Services 和 Mintlify，在美國處理資料。儲存和備份可能涉及其他國家。所需 EEA/英國保障依賴各提供方的標準合同條款或其他批准機制；Google 也使用 EU-US Data Privacy Framework。透過[聯絡](#controller)查詢保障詳情。

## 儲存期限 {#retention}

表中註明未設期限的專案確實沒有期限。刪除帳戶不會刪除 PostHog 或 Crisp 資料。透過[聯絡](#controller)發郵件，我們會按請求在這些提供方刪除。

| 記錄 | 儲存與刪除 |
| --- | --- |
| PostHog 分析 | 未設期限。關閉仍保留舊事件。可請求刪除。 |
| 處理任務和伺服器日誌 | 任務在傳送/重試期間可能儲存報告。日誌用於安全及排錯。未設總體期限，不承諾無伺服器副本。 |
| 裝置 | 包括已移除裝置，保留至刪除帳戶 |
| 帳戶和審計 | 刪除帳戶、登入方式、裝置、啟用檔案記錄、授權及成員關係。涵蓋兩款產品及遷入的 OSMates 帳戶的舊 ID。審計無期限保留；移除郵箱欄位及操作者 IP/使用者代理，但自由文字內地址可能仍在。 |
| 訂單和提供方通知 | 稅務/會計訂單未設期限。刪除移除帳戶/郵箱關聯。{merchant}、Amazon SES 和 Apple 事件保留；清理被刪帳戶的購買個人資訊、郵件收件人/互動詳情。 |
| TablePro Sync | 已同步記錄和查詢歷史保留至您刪除它們、重置金鑰或刪除帳戶為止，套餐結束後也是如此。已刪除的項目留下不含內容的標記，以便您的其他裝置也將其刪除。從空資料開始的金鑰重置會刪除您的已同步記錄和歷史。刪除帳戶會立即刪除它們以及您的金鑰和裝置；您對團隊庫的變更保留在團隊中，不帶您的姓名。備份保留較早的副本。 |
| Team Library | 已刪專案保留最後版本用於同步。普通刪除團隊後 30 天刪庫，期間可恢復。刪除唯一所有者帳戶立即刪團隊和庫。授權結束不刪庫。 |
| OSMates Mac 報告 | 每台 Mac 一份，每次新報告取代舊報告，並記錄到達時間（精確到小時）。團隊所有者或管理員移除 Mac 或關閉報告、成員登出或失去席位、團隊套餐不再包含報告或描述檔指定其他團隊，以及帳戶或團隊被刪除時刪除。每次刪除的記錄（裝置和團隊 ID、原因和時間）無期限保留，以便還原後再次刪除報告。備份保留較早的副本。 |
| 認證 | 連結/驗證碼 15 分鐘過期，7 天后刪除。門戶會話 30 天。App令牌末次使用 90 天后過期，再過 30 天刪除。郵件任務儲存明文直到清理：傳送後一天或放棄傳送後 7 天。 |
| 郵件訂閱 | 新未確認地址 30 天后刪除。已確認/遷移地址到請求刪除或同郵箱帳戶刪除為止。退訂仍保留地址並標為退訂。 |
| 抑制名單 | 退信/投訴地址及首次/末次日期在帳戶/訂閱刪除後仍保留，以阻止再發。未設期限。 |
| Google Analytics | 使用者/事件資料 2 個月；彙總標準報告另計 |
| Cloudflare Web Analytics | 我們可檢視最近六個月瀏覽總數 |
| 支援 | Crisp 對話和郵箱訊息保留至刪除，包括按請求刪除。未設期限。 |
| 面向學生與教師的 Pro | 學校文件在作出決定時刪除，如無人審核則在提交 14 天後刪除，從不進入備份。決定記錄（姓名、學校、角色、年齡層、學號雜湊、文件指紋、請求國家、同意及決定）保留至所核發授權結束後 12 個月，或拒絕後 12 個月，並隨帳戶刪除。年齡層保留至刪除帳戶。 |
| 備份和遷移檔案 | 未設期限。刪帳戶不刪副本。舊完整資料庫含姓名/郵箱、授權、訂單、團隊、裝置名、訂閱者、beta 註冊、郵件、使用報告及帶 IP 的授權日誌。OSMates 以前的帳戶資料庫在帳戶遷移 14 天後刪除；最終副本保留在備份中。 |

## 選擇和權利 {#rights}

使用App開關、網站 Cookie settings 和退訂更改可選處理。撤回同意只向後生效，不影響之前處理的合法性。開關不刪舊資料或停止伺服器分析。在[門戶 Settings]({account})匯出或刪帳戶；並非涵蓋保留表中所有記錄。匯出不包含 TablePro Sync 資料，這些資料由您的裝置保存。

依居住地，可要求訪問、更正、刪除、限制、可攜帶或反對合法利益處理。無需帳戶：郵件[聯絡](#controller)。我們可能詢問查詢記錄所需資訊，如安裝 ID。切勿透過郵件明文傳送授權金鑰。我們在一個月內答覆。您可向資料保護機關投訴。法律儲存義務可能限制刪除。

### 地區權利 {#regional-rights}

**加利福尼亞州居民**。California Consumer Privacy Act 賦予您了解我們收集哪些個人資訊、要求刪除、拒絕出售，以及不因行使這些權利而受到差別待遇的權利。我們不出售個人資訊。

## 兒童 {#children}

TablePro 帳戶供年滿 13 歲的使用者使用。未滿 18 歲，或未達您居住地的成年年齡時，須依[條款](/zh-Hant/terms#account)所述取得父母或監護人同意。面向學生與教師的 Pro 會先詢問您的年齡層，只儲存該年齡層，拒絕未滿 13 歲者，並僅接受年滿 16 歲者提交學校文件。如認為未滿 13 歲的兒童已向我們提供個人資料，請聯絡我們刪除。

## 安全 {#security}

服務流量使用 HTTPS。TablePro Sync 加密其同步的所有內容，Team Library 加密密碼，均在資料離開您的裝置前於裝置上完成。帳戶無密碼。登入憑據及團隊 API 令牌以雜湊儲存，[儲存期限](#retention)中的臨時郵件任務除外。系統訪問限於 {publisherName} 和[接收方](#sharing)。沒有系統絕對安全。透過[安全頁面](/zh-Hant/security#report)報告漏洞。

## 變更 {#changes}

頁面顯示最後更新日期。舊版本保留在[公開網站倉庫歷史]({webGithub}/commits/main/resources/data/legal/en/privacy.md)。新用途開始前我們會更新本政策，依法直接通知，並在需要時重新徵求同意。
