---
title: 隐私政策
description: TablePro 收集的数据、用途、接收方、保存时间，以及您的选择和权利。
updatedAt: "2026-12-04"
---

本政策涵盖 Mac、Linux、iPhone 和 iPad 上的 TablePro；tablepro.app；docs.tablepro.app；以及账户、购买、支持和邮件订阅服务。[技术清单](https://docs.tablepro.app/security/privacy)列出字段、端点和控制选项。应用源码位于[公开仓库]({github})。TablePro 账户也是 OSMates 的账户，因此本政策也涵盖 OSMates 发送到账户的内容和 OSMates 的购买。OSMates 的应用和网站适用 [OSMates 隐私政策](https://osmates.com/privacy)。

## 概要 {#summary}

普通查询和结果在您的设备与数据库之间传输。使用数据不含 SQL、结果行或凭据。您选择用 TablePro Sync 同步或发布到 Team Library 的内容则不同：它存储在我们的服务器上，如果您使用组织的服务器，则存储在该服务器上。TablePro Sync 的内容以端到端加密方式发往那里，我们无法读取；我们仍能看到元数据，例如您同步的每种项目数量、大致大小以及更改时间。Team Library 的内容仍可由我们读取，但其密码除外，密码以端到端加密方式发送。您发送给支持或与 AI 及外部工具共享的内容会到达相应接收方。

Mac 和 Linux 默认开启使用数据，可关闭。已发布的 iPhone 和 iPad 应用只在您同意后发送报告。直接发送的分析数据可关联账户和购买记录。关闭不会停止账户请求或服务器分析。

网站统计访问并在每页加载 Crisp。Google Analytics Cookie 需要您的选择。邮件订阅测量打开和点击。删除账户仍会留下部分记录，包括 PostHog 和 Crisp 中的数据。请阅读[保存期限](#retention)和[权利](#rights)。[控制者](#controller)也接受无账户的隐私请求。

一个 TablePro 账户同时用于 TablePro 和 OSMates。两款产品的账户数据位于同一个数据库，服务器事件注明所属产品，导出和删除涵盖两款产品。参阅[两款产品共用一个账户](#osmates)。

<span id="contact"></span>

## 负责方 {#controller}

{publisherName} 是位于{publisherCountry}的独立开发者，也是本政策所述个人数据的控制者。联系 [{email}](mailto:{email})。我们没有数据保护官。对于团队，我们作为控制者管理账户、邀请和服务记录。Team Library 发布内容按团队指示处理；团队决定发布什么及谁能访问。{publisherName} 也开发 OSMates，是 TablePro 账户中 OSMates 数据的控制者。

<span id="lawful-basis"></span>

## 收集的数据和目的 {#data-use}

对于欧洲经济区和英国，各目的列明法律依据：合同（第 6(1)(b) 条）、合法利益（6(1)(f)）、同意（6(1)(a)）或法定义务（6(1)(c)）。我们不做产生法律或类似重大影响的自动决策。

<span id="mac-account"></span>

### 账户和设备 {#account}

免费本地使用无需账户。账户服务需要电子邮箱。我们保存姓名、语言、登录方式、许可证、订单、设备、团队角色及席位。Mac 和 Linux 设备注册发送机器标识、设备名、平台及应用/系统版本。设备名可能包含您的姓名。此流程与使用数据分开。目的和依据是按合同提供账户与套餐。

登录使用邮件链接和验证码、通行密钥或 Apple、GitHub、Google。通行密钥记录包括公钥、名称、同步状态和使用日期。身份提供方给出 ID 和已验证邮箱；Apple 还可能提供姓名。Apple 令牌加密保存，在解绑或删除账户时撤销。账户变更记录附带 IP 和用户代理。合法利益是保护账户及调查滥用。

[账户门户]({account})提供资料及登录方式修改、设备管理、JSON 导出和账户删除。拥有含其他成员的团队时不能删除账户。导出和删除涵盖 TablePro 和 OSMates：导出为每个许可证、设备和席位标注所属产品，删除前门户会列出账户拥有的每款产品。删除会取消两款产品的所有有效订阅，不退款。[保存期限](#retention)说明保留内容。

### TablePro 和 OSMates 共用一个账户 {#osmates}

TablePro 账户是 TablePro 和 OSMates 共用的一个账户，运行在同一台服务器上。两款产品的账户数据位于同一个数据库。个人资料、登录方式和团队成员关系由两者共用；许可证、订单、设备和席位各属于一款产品，一款产品的席位不是另一款产品的席位。Team Library、面向学生和教师的 Pro 以及邮件订阅仅属于 TablePro。

在 OSMates 中登录会按[账户和设备](#account)所述注册该 Mac，使用由其硬件 UUID 派生的标识，从不发送 UUID 本身。之后 Mac 以签名的使用权凭证接收其 OSMates 许可证。无网络的 Mac 使用为其标识生成的激活文件激活，文件包含您的账户 ID 和该 Mac 的许可证；我们保存每个文件的记录。AWS KMS 为 OSMates 的使用权凭证和激活文件签名，因此会收到其内容。

OSMates 以前位于 account.osmates.com 的账户服务中的账户按以下规则迁入 TablePro 账户。邮箱与某个 TablePro 账户的邮箱相同且双方均已验证的账户会合并到该账户。没有匹配的账户作为独立账户迁入。若只有未验证的地址或已关联的登录方式相同，我们会手动将其合并到该账户，或不迁移它；未迁移的账户随旧数据库一起删除。我们将以前的账户 ID 与账户关联保存，以便支持时查找，包括通过迁移前签发的激活文件查找。为 osmates.com 创建的通行密钥不会迁移；请在门户中新建。迁移和合并账户基于我们让每人保留一个账户及其许可证和设备的合法利益；您可通过[权利](#rights)提出反对。

### 购买 {#purchases}

{merchant}（Polar Software, Inc.）是 merchant of record 和转售商，按自己的条款收集姓名、邮箱、账单地址及付款信息，处理付款、税务、收据和争议。我们从不接收完整银行卡信息。{merchant} 销售 TablePro 和 OSMates。它为两款产品按每个账户和每个团队各保存一条客户记录，其客户门户显示两款产品的订单。

我们为结账、税务和币种发送购买内容、语言、访问来源及 IP。我们接收买方及账单详情、金额、订单/订阅 ID、续订、取消和退款。订单保留邮箱、账单国家、金额及来源归因。未登录购买会在必要时为该邮箱创建未验证账户。取消原因和评论发送至 {merchant} 并随订阅保存。处理履行购买合同；税务及会计记录履行法定义务。缺少必要信息无法结账。在 [{merchant} 门户]({portal})管理账单；参阅[条款](/zh-Hans/terms)和[退款](/zh-Hans/refund-policy)。购买 OSMates 需要已登录的账户；适用 OSMates 的[条款](https://osmates.com/terms)和[退款政策](https://osmates.com/refund)。

### 面向学生和教师的 Pro {#education}

申请面向学生和教师的 Pro 时，我们会询问您的年龄段（未满 13 岁、13 至 15 岁、16 至 17 岁，或 18 岁及以上），未满 18 岁时还会询问您的父母或监护人是否同意。我们只保存年龄段和该回答，从不保存出生日期，并拒绝未满 13 岁者。我们将您账户的邮箱地址与公开的学校域名列表对照，向该地址发送确认码，并在许可证上记录符合条件的学校域名。PostHog 接收该域名，从不接收您的邮箱地址。

如果无法以这种方式核实您的地址，年满 16 岁后可提交学校文件。我们保存您的角色（学生或教师）、全名、学校名称和网站、仅以无法还原的带密钥哈希形式保存的学号、文件或您的教职工页面链接、Cloudflare 为该请求报告的国家，以及您同意的时间和同意文本版本。我们应您的请求，在授予许可证前使用这些信息判断您是否符合条件；依据是您在订立合同前要求采取的步骤（第 6(1)(b) 条），您也会在表单中给予同意。为防止滥用，我们会将文件指纹和学号哈希与其他账户的申请比对。

文件存放在一个不做备份的专用 Cloudflare R2 存储桶中，等待我们作出决定，并在决定时删除；如无人审核，则在 14 天后删除。文件从不进入我们的数据库、日志、邮件或备份。请勿发送身份证、护照或银行卡；如收到此类文件，我们会拒绝并立即删除。决定记录见[保存期限](#retention)。

### 团队和共享内容 {#library}

邀请人提供邮箱、角色及席位选择。所有者和管理员查看成员姓名/邮箱、邀请及团队变更，包括受邀地址，但看不到审计 IP 或浏览器。成员查看团队、套餐、席位数及自己的角色。我们按合同使用这些记录提供团队服务。

在 Mac 发布到 Team Library 会把连接设置和已保存查询上传服务器，供有权限成员使用。设置包括主机、端口、数据库、用户名、SSH/SSL、启动命令、Tunnel Command 和 AI 设置。查询包括名称、SQL、关键词和文件夹。我们可以读取这些内容。连接的密码、SSH 密码和 TOTP 密钥使用团队密钥端到端加密后发送，所有者或管理员确认成员后，该成员才会获得团队密钥；我们以密文形式存储它们。只有在团队同步密码时才会发送这些内容，关闭该选项会从我们的服务器删除团队已存储的密码。密钥口令留在 Mac 上。SQL 或其他自由文本中输入的秘密不会被删除，仍可读取。库显示最后修改者。成员还能看到其他成员的密钥何时更改，以及谁确认了谁。退出团队不会自动清除共享内容。参阅[删除时间](#retention)。Team Catalog 则写入您选择的共享文件夹。

### TablePro Sync {#sync}

TablePro Sync 在您于 Mac 应用中选择开启前保持关闭，需要 Pro、Team 席位或您组织服务器上的席位。它将您同步的内容发送到我们的服务器；如果您登录了组织的服务器，则发送到该服务器。该组织运营其服务器，并决定数据在那里保存多久；本节说明的是我们的服务器。

它同步连接、分组和标签、项目、SSH 配置和凭据配置、已保存查询及其文件夹、收藏夹、表文件夹、设置和查询历史。您标记为 Local only 的连接留在设备上。除非您关闭，密码也会同步：包括连接、SSH 和凭据配置的密码、密钥口令和 TOTP 密钥。

TablePro Sync 同步的所有内容都在您的设备上进行端到端加密，所用密钥由您已批准的设备持有，并可用您的恢复密钥还原：包括连接及其主机、用户名和文件路径、配置、已保存查询及其 SQL、设置、收藏夹、密码和其他秘密，以及查询历史。我们以密文形式、在不指明任何内容的 ID 下存储这些内容，无法读取。0.89.0-beta.6 之前的测试版会以可读形式发送这些项目（密码和历史除外）；我们已从服务器删除这些副本，但[备份](#retention)中可能仍有保留。为运行服务，我们仍能看到以下信息。谁和何时：您的账户、团队成员身份和角色；您的设备及其名称、平台和 App 版本；每次同步的时间和 IP 地址；设备批准请求及其平台和时间，以及待处理的密钥重置及其取消；将每个请求关联到设备的密钥指纹；以及最后更改每条记录的账户和设备。密钥：您的公钥及其变更时间，例如移除设备、恢复账户、更换恢复密钥或重置时；您密钥的每个版本保留哪些设备；以及在团队中谁在何时确认了谁、谁更换了每个团队密钥。数据的形态：每个项目的类型，即每种项目的数量和每个项目的更改时间；哪些项目含有哪类秘密，例如哪些连接有密码，以及每个秘密属于哪个项目；每个项目、秘密和历史条目的密钥版本和大致大小；以及您的历史条目数量、大小和发送时间。历史条目的 ID 是随机的并分批发送，因此不会显示您运行查询的时间。已登录但尚未批准的会话也能读取相同的密钥信息。服务器日志记录每个请求的 IP 地址和用户代理；批准设备或重置密钥等关键操作会连同这些信息记录在您账户的审计事件中。

目的和依据是按合同提供您选择的同步服务。已同步数据会保留至您删除它、重置密钥或删除账户为止，套餐结束后也是如此；参阅[保存期限](#retention)。门户中的账户导出不包含已同步数据；这些数据由您的设备保存。

### 使用和服务分析 {#analytics}

我们的合法利益是了解使用、修复问题及统计购买。Mac 和 Linux 发送[应用](#apps)中所述数据。服务器也向 PostHog 发送登录、购买、设备和团队事件，含账户 ID，不含姓名/邮箱。这些 ID 将应用使用与服务活动关联。服务器事件涵盖 TablePro 和 OSMates：关于某款产品的事件会注明该产品，同时使用两款产品的账户在 PostHog 中是同一个人。开关停止应用事件，不停止必要账户请求或服务器事件。通过[权利](#rights)提出反对或删除要求。

### 订阅邮件和电子邮件 {#newsletter}

Amazon SES 发送验证码、邀请、账户通知和订阅邮件。登录、账户和许可证邮件涵盖 TablePro 和 OSMates；订阅邮件仅属于 TablePro。服务邮件履行您请求的服务。新邮件订阅需确认并基于同意。我们保存地址、语言、注册/确认时间、IP、用户代理、注册页面及同意文本版本。

每封订阅邮件通过图片和 `links.news.tablepro.app` 测量每位收件人的打开及点击。Amazon SES 接收时间、链接、IP 和用户代理，再传给服务器统计。屏蔽图片停止打开测量，不停止点击测量。退订及邮件链接不被跟踪。没有单独的测量开关。通过邮件或邮件应用的一键退订停止接收；之后不发确认邮件。重新订阅需确认。永久退信及垃圾邮件投诉会停止发送。通过[联系](#controller)要求删除地址。

旧服务器名单中所有未退订地址均已迁移，无论是否确认，包括买家、许可证持有人和 beta 注册者。已退订地址保持退订；退信/投诉地址进入抑制名单。参阅[保存期限](#retention)。

### 支持 {#support}

您发送的消息、附件及诊断会到达我们和所用支持服务，其中可能包含您附上的数据库内容或秘密。网站/门户加载聊天时，Crisp 接收 IP、浏览器及浏览页面。开始对话后保留 IP。我们提供页面语言；门户已登录时还提供账户邮箱和 ID。在门户中，聊天还会带上页面所属产品：TablePro 或 OSMates。每页加载聊天基于提供支持的合法利益。您发起的对话基于同意。

## 您的应用 {#apps}

| 应用和版本 | 使用数据 | 控制 |
| --- | --- | --- |
| Mac 0.86.0，从 0.86.0-beta.1 起 | 直接发往 PostHog；默认开启 | Settings > General > Privacy |
| Linux 从 0.1.0-beta.1 起 | 直接发往 PostHog；默认开启 | Preferences > General > Privacy |
| 已发布的 iPhone 和 iPad | 经服务器报告；同意前关闭 | Settings > Privacy |

<span id="mac-local"></span>

### 设备上的数据 {#local-data}

本地日志和标签页留在设备。连接列表和查询历史也留在设备，除非您开启 [TablePro Sync](#sync) 或选择共享功能；TablePro Sync 以端到端加密方式发送它们。数据库流量发往所选服务器。密码使用平台凭据存储；TablePro Sync 和 Team Library 也会以端到端加密方式发送密码。Mac 引用磁盘原位置的 SSH 密钥。使用分析不含主机名、用户名、SQL、行或凭据。TablePro Sync、Team Library、[集成](#integrations)和支持有本文说明的例外。

### Mac {#mac-app}

以下直接分析和账户行为从 0.86.0 开始，包括 0.86.0-beta.1。登录会注册 Mac 并获取套餐。账户令牌留在该 Mac 钥匙串，绝不通过 iCloud Keychain 同步。已有许可证密钥换成登录后在本地删除。

#### Mac 使用数据 {#mac-usage-report}

默认开启，发送首个事件前不会询问。在 **设置 > 通用 > 隐私 (Settings > General > Privacy)** 关闭 **共享使用数据 (Share usage data)**。关闭状态启动不会运行 PostHog 库。不发送自动崩溃报告；PostHog 崩溃捕获被禁用。

事件涵盖每日使用及打开连接的类型/数量、首次尝试连接、成功连接及首次运行查询（按数据库类型）、付费功能限制及原因、升级点击、登录方式/退出，以及许可证购买提示的展示和回答。PostHog 添加设备、屏幕、网络、会话、应用和系统信息，并接收 IP 推算大致位置。登录前使用随机安装 ID，不建个人档案。登录后使用账户 ID，档案含版本、架构、语言及推算位置。退出生成新随机 ID。参阅[字段和端点](https://docs.tablepro.app/security/privacy#usage-data)。

#### 更新和插件 {#mac-updates}

应用通过 updates.tablepro.app 从 GitHub 获取更新源和插件目录。下载及下载计数也访问 GitHub。请求带 IP 和用户代理。在 **设置 > 通用 > 软件更新 (Settings > General > Software Update)** 关闭 **自动检查更新 (Automatically check for updates)** 可停止自动检查。插件目录没有关闭选项。[技术说明](https://docs.tablepro.app/security/privacy#update-checks)也列出旧版本更新源。

#### 较早的 Mac 版本 {#mac-license}

0.86.0 前，同一默认开启的开关控制发送至服务器的报告。包含机器 ID 哈希、系统/应用详情、连接类型/数量、许可证状态、首次尝试及成功日期。更新设置会发送，但服务器丢弃。当前服务器附 Cloudflare 国家信息转发 PostHog，不带 IP 或许可证密钥，不创建个人档案。机器 ID 可关联账户设备。目前不保存专门的心跳历史，但任务、日志、备份和旧档案可能保留数据。参阅[保存期限](#retention)。

旧版仅在输入密钥后访问许可证服务。检查发送密钥、机器 ID、Mac 名及版本。设备记录属于账户；激活/停用审计附 IP 和用户代理。[技术清单](https://docs.tablepro.app/security/privacy#older-mac-reports)列出字段与时间。

### iPhone 和 iPad {#ios-app}

已发布应用在首次启动或 **设置 > 隐私 (Settings > Privacy)** 启用 **共享使用数据 (Share Usage Data)** 前不发送使用报告。依据为同意。每日报告经服务器向 PostHog 转发，不含 IP，附 Cloudflare 国家且无个人档案。包含 Apple 设备标识哈希、平台、版本、架构、语言、连接类型/数量及首次尝试、成功和首次运行查询的日期。始终报告无许可证；无更新设置。应用不检查账户、许可证、更新或插件。

数据库/SSH、可选 iCloud 及 SQL Server 的 Microsoft Entra 登录会向相应服务发数据。密码和粘贴的 SSH 密钥在钥匙串；证书和历史在设备。连接加入本地 Spotlight 索引。运行中查询的 Live Activity 可在锁屏显示 SQL，除非开启 Hide Query。另有 Apple 的 Share With App Developers 设置，可通过 App Store Connect 向我们提供崩溃报告及统计。应用本身无崩溃报告器或第三方分析库。参阅 [iOS](https://docs.tablepro.app/ios#privacy)。

### Linux {#linux-app}

从 0.1.0-beta.1 起，登录按[账户](#account)所述注册设备。秘密使用桌面密钥环。包管理器更新遵循所选分发方设置。应用不自动上传崩溃报告。

#### Linux 使用数据 {#linux-usage-data}

从 0.1.0-beta.1 默认开启。在 Preferences > General > Privacy 关闭 Share usage data。事件直接到 PostHog EU：每日使用及连接类型/数量、首次尝试/成功及按类型的首次查询、登录/退出、升级点击、许可证提示展示及 Buy 回答。附安装/账户 ID、版本、架构、界面语言及 SDK 元数据。PostHog 接收 IP 并推算位置。登录前随机 ID，无个人档案；之后账户档案关联使用和购买。退出重置 ID。事件不含主机名、SQL、行或凭据。设备注册另外包含主机名。

关闭停止新发送，已在途请求可能完成。不会清除旧事件或停止账户请求/服务器分析。参阅[保存期限](#retention)、[权利](#rights)及[技术清单](https://docs.tablepro.app/security/privacy#linux-usage-data)。

<span id="mac-third-parties"></span>

## 您选择的服务 {#integrations}

数据库、SSH 和代理提供方直接接收您要求的流量。配置后的连接登录服务接收认证请求。Apple Maps 提供地图图块；DuckDB 提供查询用扩展。下载的连接/AI 辅助程序访问其提供方。各自条款适用。

### iCloud 和 Handoff {#icloud}

可选 iCloud Sync 将连接、分组、标签、设置、查询及 SSH 配置存入私人 CloudKit。 在 Mac 上，还会同步表和数据库收藏夹及文件夹，以及凭据配置的名称、用户名和密码模式，不含配置中的密码。Apple 托管，我们无法读取。密码同步单独控制，默认关闭，使用端到端加密 iCloud Keychain。Mac 上也适用于写入同一存储的其他秘密，如 AI 密钥及旧许可证密钥。账户令牌从不同步。Mac 需 Pro 或 Team；iOS 免费。Handoff 在 Apple 设备间传连接 ID 和表名，无表时传连接名/主机，不传凭据。参阅[控制](https://docs.tablepro.app/features/icloud-sync)。

### AI 和外部工具 {#ai-tools}

AI 请求直接发往所选提供方或本地模型，可能包含提示、结构、SQL 和对话。附加网格结果行默认关闭。获准的 AI 查询工具返回的结果也进入对话并发往提供方，不受附加开关限制。GitHub Copilot 从 npm 下载辅助程序，初始开启向 GitHub 发送遥测数据 (Send telemetry to GitHub)。

MCP 默认关闭，禁用时无法启动，包括桥接和配对请求。启用后，已认证客户端可按授权请求数据。AI 客户端可将结果发至自己的服务。外部 MCP 服务器接收已批准的工具参数。参阅 [AI/MCP 控制](https://docs.tablepro.app/security/privacy#ai-providers)。

## 网站和浏览器存储 {#website}

服务器及 Cloudflare 接收 IP、用户代理和页面请求。Cloudflare Web Analytics 统计浏览、来源、加载时间、浏览器/系统/设备类别及国家，不使用浏览器存储或指纹。合法利益是了解和维护网站。

Google Analytics 以 Consent Mode 加载。在 Allow 前发送无 Cookie、无已存设备 ID 的页面信号。同意后启用 Cookie 及访问、下载、结账测量。广告存储、个性化及广告用户数据始终拒绝。Google 表示 GA4 不存储 IP。

Crisp 在网站/门户每页加载，见[支持](#support)。指向或 Tab 到 Buy 会从 jsDelivr 加载 {merchant} 脚本，向其提供 IP/浏览器；点击才打开结账。开始订阅表单会加载 Turnstile 防滥用，依据合法利益。国家查询和时区用于语言/地区优惠建议，依据合法利益；请求无 Cookie，页面不保存回答。

首次访问创建 `tablepro:attribution`，保存 90 天：标签/来源、着陆页和日期。结账时服务器将来源作为元数据传给 {merchant}，随订单保存，并随结账/付款事件发给 PostHog。着陆页和日期不保留。依据是衡量购买来源的合法利益。公开订阅、结账和优惠请求省略凭据，不设门户 Cookie。门户无分析脚本，但服务器发送服务事件。

### 文档网站 {#docs}

Mintlify 托管 docs.tablepro.app。页面、Google Fonts 和 GitHub 星标请求向这些提供方披露 IP/浏览器。文档单独询问分析同意。Allow 前不保存分析 Cookie 或访客 ID。Allow 启用 Google Analytics 和 Mintlify ID。文档页脚 Cookie settings 可撤回并删除它们。主站选择不会跨到此来源。

### Cookie 和存储 {#cookies}

Cloudflare Web Analytics 不在浏览器保存内容。公开页面不设第一方 Cookie。以下存储期限与提供方保留期不同。必要存储维持登录或选择；同意和合法利益用途列在此处。

| 名称/服务 | 目的与触发 | 期限与控制 |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | 同意后的 Google Analytics | 最长 2 年；拒绝即删除 |
| `tablepro:analytics-consent` | 必要的选择记录，网站/文档各自保存 | 直到清除 |
| `tablepro:attribution` | 随结账发送首次来源；合法利益 | 90 天 |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | 外观、所选/忽略语言、已关闭促销、所选 Linux 安装方式；合法利益 | 直到清除；门户主题独立 |
| `mintlify_anonymous_id` | 文档访客 ID，在该处同意后 | 直到清除或拒绝 |
| `crisp-client/` Cookie | 每页加载后的聊天延续；合法利益 | 6 个月，返回续期 |
| `__Host-tp_session` | 必要门户登录 | 登录后 30 天；登录过程最多 10 分钟；退出删除 |
| `locale`, `context`, `sign-in-return-to` | 门户语言、Personal/团队视图、返回页；合法利益 | 前两项直到清除；返回页 15 分钟 |

在页脚 Cookie settings 或此处更改分析同意：

<cookie-settings></cookie-settings>

## 接收方 {#sharing}

| 接收方 | 数据与目的 |
| --- | --- |
| [OVH]({ovhPrivacy}) | 服务器、服务记录和 TablePro Sync 数据托管 |
| [Cloudflare]({cloudflarePrivacy}) | DNS/代理、R2/备份、待审核的学校文件、Turnstile、Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | Amazon SES 邮件、投递及互动；CloudFront 链接、SNS/SQS 事件；KMS 为 OSMates 使用权凭证和激活文件签名 |
| [PostHog EU]({posthogPrivacy}) | 应用/服务器分析；账户 ID，无姓名/邮箱；直接请求含 IP；服务器事件注明 TablePro 或 OSMates |
| [{merchant}]({merchantPrivacy}) | 独立 merchant of record；结账、账单及购买；销售 TablePro 和 OSMates |
| [Crisp]({crispPrivacy}) | 聊天、浏览器/页面及已登录账户身份；门户聊天所属产品 |
| [Google]({googlePrivacy}) | 网站/文档分析及字体；所选账户登录 |
| [Mintlify]({mintlifyPrivacy}) | 文档托管和获同意的测量 |
| [GitHub]({githubPrivacy}) | 下载、更新、插件、星标、公开 issue 和可选登录 |
| [Apple]({applePrivacy}) | 可选登录；应用/集成所述服务及诊断 |
| [jsDelivr]({jsdelivrPrivacy}) | 结账脚本请求含 IP/浏览器 |

团队成员按角色接收共享内容及账户详情。集成接收您指定发送的数据。我们不出售个人数据或为广告共享。其他披露仅在法律要求时进行。提供方自己的政策也适用。

## 处理地点 {#transfers}

OVH 服务器和 Amazon SES 在新加坡（SES 为 `ap-southeast-1`）。为 OSMates 使用权凭证签名的 AWS KMS 密钥也在新加坡。PostHog 在欧盟。Crisp 总部在法国。{publisherName} 从越南运营。美国提供方，包括 {merchant}、Google、GitHub、Cloudflare、Amazon Web Services 和 Mintlify，在美国处理数据。存储和备份可能涉及其他国家。所需 EEA/英国保障依赖各提供方的标准合同条款或其他批准机制；Google 也使用 EU-US Data Privacy Framework。通过[联系](#controller)查询保障详情。

## 保存期限 {#retention}

表中注明未设期限的项目确实没有期限。删除账户不会删除 PostHog 或 Crisp 数据。通过[联系](#controller)发邮件，我们会按请求在这些提供方删除。

| 记录 | 保存与删除 |
| --- | --- |
| PostHog 分析 | 未设期限。关闭仍保留旧事件。可请求删除。 |
| 处理任务和服务器日志 | 任务在发送/重试期间可能保存报告。日志用于安全及排错。未设总体期限，不承诺无服务器副本。 |
| 设备 | 包括已移除设备，保留至删除账户 |
| 账户和审计 | 删除账户、登录方式、设备、激活文件记录、许可证及成员关系。涵盖两款产品及迁入的 OSMates 账户的旧 ID。审计无期限保留；移除邮箱字段及操作者 IP/用户代理，但自由文本内地址可能仍在。 |
| 订单和提供方通知 | 税务/会计订单未设期限。删除移除账户/邮箱关联。{merchant}、Amazon SES 和 Apple 事件保留；清理被删账户的购买个人信息、邮件收件人/互动详情。 |
| TablePro Sync | 已同步记录和查询历史保留至您删除它们、重置密钥或删除账户为止，套餐结束后也是如此。已删项目留下不含内容的标记，以便您的其他设备也将其删除。从空数据开始的密钥重置会删除您的已同步记录和历史。删除账户会立即删除它们以及您的密钥和设备；您对团队库的更改保留在团队中，不带您的姓名。备份保留较早的副本。 |
| Team Library | 已删项目保留最后版本用于同步。普通删除团队后 30 天删库，期间可恢复。删除唯一所有者账户立即删团队和库。许可证结束不删库。 |
| 认证 | 链接/验证码 15 分钟过期，7 天后删除。门户会话 30 天。应用令牌末次使用 90 天后过期，再过 30 天删除。邮件任务保存明文直到清理：发送后一天或放弃发送后 7 天。 |
| 邮件订阅 | 新未确认地址 30 天后删除。已确认/迁移地址到请求删除或同邮箱账户删除为止。退订仍保留地址并标为退订。 |
| 抑制名单 | 退信/投诉地址及首次/末次日期在账户/订阅删除后仍保留，以阻止再发。未设期限。 |
| Google Analytics | 用户/事件数据 2 个月；汇总标准报告另计 |
| Cloudflare Web Analytics | 我们可查看最近六个月浏览总数 |
| 支持 | Crisp 对话和邮箱消息保留至删除，包括按请求删除。未设期限。 |
| 面向学生和教师的 Pro | 学校文件在作出决定时删除，如无人审核则在提交 14 天后删除，从不进入备份。决定记录（姓名、学校、角色、年龄段、学号哈希、文件指纹、请求国家、同意及决定）保留至所授予许可证结束后 12 个月，或拒绝后 12 个月，并随账户删除。年龄段保留至删除账户。 |
| 备份和迁移档案 | 未设期限。删账户不删副本。旧完整数据库含姓名/邮箱、许可证、订单、团队、设备名、订阅者、beta 注册、邮件、使用报告及带 IP 的许可证日志。OSMates 以前的账户数据库在账户迁移 14 天后删除；最终副本保留在备份中。 |

## 选择和权利 {#rights}

使用应用开关、网站/文档 Cookie settings 和退订更改可选处理。撤回同意只向后生效，不影响之前处理的合法性。开关不删旧数据或停止服务器分析。在[门户 Settings]({account})导出或删账户；并非涵盖保留表中所有记录。导出不包含 TablePro Sync 数据，这些数据由您的设备保存。

依居住地，可要求访问、更正、删除、限制、可携带或反对合法利益处理。无需账户：邮件[联系](#controller)。我们可能询问查找记录所需信息，如安装 ID。切勿通过邮件明文发送许可证密钥。我们在一个月内答复。您可向数据保护机关投诉。法律保存义务可能限制删除。

### 地区权利 {#regional-rights}

**加利福尼亚州居民**。California Consumer Privacy Act 赋予您了解我们收集哪些个人信息、要求删除、拒绝出售，以及不因行使这些权利而受到差别待遇的权利。我们不出售个人信息。

## 儿童 {#children}

TablePro 账户面向年满 13 岁的用户。未满 18 岁，或未达到您居住地的成年年龄时，须按[条款](/zh-Hans/terms#account)所述获得父母或监护人同意。面向学生和教师的 Pro 会先询问您的年龄段，只保存该年龄段，拒绝未满 13 岁者，并仅接受年满 16 岁者提交学校文件。如认为未满 13 岁的儿童已向我们提供个人数据，请联系我们删除。

## 安全 {#security}

服务流量使用 HTTPS。TablePro Sync 加密其同步的所有内容，Team Library 加密密码，均在数据离开您的设备前于设备上完成。账户无密码。登录凭据及团队 API 令牌以哈希保存，[保存期限](#retention)中的临时邮件任务除外。系统访问限于 {publisherName} 和[接收方](#sharing)。没有系统绝对安全。通过[安全页面](/zh-Hans/security#report)报告漏洞。

## 变更 {#changes}

页面显示最后更新日期。旧版本保留在[公开网站仓库历史]({webGithub}/commits/main/resources/data/legal/en/privacy.md)。新用途开始前我们会更新本政策，依法直接通知，并在需要时重新征求同意。
