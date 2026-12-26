import type { Messages } from '../../types.ts';

export default {
    "currency": {
        "pattern": "${amount}",
        "decimal": ".",
        "group": ","
    },
    "cycles": {
        "legend": "计费周期",
        "monthly": "按月",
        "yearly": "按年",
        "lifetime": "一次性"
    },
    "captions": {
        "monthly": "取消前每月自动续订。",
        "yearly": "取消前每年自动续订。比按月支付十二次低 {percent}%。",
        "yearlyByTier": "取消前每年自动续订。相比按月支付十二次，Pro 低 {starterPercent}%，Team 低 {teamPercent}%。",
        "lifetime": "一次付费，包含所有更新和所有新增的 Pro 功能。"
    },
    "tiers": {
        "free": {
            "name": "免费",
            "description": "基础数据库工具，无试用期限。",
            "activation": "无需注册即可使用应用。",
            "includesTitle": "包含",
            "includes": [
                "所有受支持的引擎",
                "SQL 编辑器和数据网格",
                "AI 助手和 MCP 服务器",
                "Safe Mode",
                "iPhone 和 iPad 应用"
            ]
        },
        "starter": {
            "name": "Pro",
            "description": "付费功能，供一人使用。",
            "activation": {
                "one": "1 人，{count} 台 Mac、Windows 或 Linux 电脑。",
                "other": "1 人，最多 {count} 台 Mac、Windows 或 Linux 电脑。"
            },
            "includesTitle": "免费版的全部功能，外加",
            "cta": "购买 Pro"
        },
        "team": {
            "name": "Team",
            "description": "人人都有 Pro，外加共享连接。",
            "activation": {
                "one": "每个席位 1 人，{count} 台 Mac、Windows 或 Linux 电脑。",
                "other": "每个席位 1 人，最多 {count} 台 Mac、Windows 或 Linux 电脑。"
            },
            "includesTitle": "Pro 的全部功能，外加",
            "cta": "购买 Team",
            "subscriptionOnly": "Team 按月或按年订阅。"
        },
        "selfHosted": {
            "name": "Enterprise Self-Hosted",
            "description": "TablePro 同步服务器部署在您自己的基础设施上，通过您的身份提供商登录。每席位每年 {price}，{min} 个席位起。<link>价格和条款</link>",
            "cta": "申请评估"
        },
        "enterprise": {
            "name": "Enterprise",
            "description": "使用公司账号登录、强制执行的策略、审计日志、MDM。",
            "cta": "联系我们"
        }
    },
    "units": {
        "starter": {
            "monthly": "每月",
            "yearly": "每年",
            "lifetime": "一次付费"
        },
        "team": {
            "monthly": "每席位每月",
            "yearly": "每席位每月，按年付费"
        }
    },
    "seats": {
        "label": "席位数",
        "noun": "席位数",
        "minimum": "最少 {min} 个席位。",
        "bounds": "最少 {min} 个席位，最多 {max} 个。",
        "clamped": {
            "min": "已调整为最少的 {min} 个席位。",
            "max": "已调整为最多的 {max} 个席位。"
        },
        "total": {
            "monthly": {
                "one": "{count} 个席位：每月 {total}",
                "other": "{count} 个席位：每月 {total}"
            },
            "yearly": {
                "one": "{count} 个席位：每年 {total}",
                "other": "{count} 个席位：每年 {total}"
            }
        }
    },
    "prioritySupport": {
        "name": "优先支持",
        "detail": {
            "one": "优先回复 Team 客户的邮件，并在一个工作日内答复。",
            "other": "优先回复 Team 客户的邮件，并在 {count} 个工作日内答复。"
        }
    },
    "allFeatures": "所有付费功能",
    "refund": {
        "one": "Pro 和 Team 在购买或续订后 {count} 天内可退款（<link>退款政策</link>）。",
        "other": "Pro 和 Team 在购买或续订后 {count} 天内可退款（<link>退款政策</link>）。"
    },
    "finePrint": "价格以美元计；{merchant} 在结账时加收销售税或增值税。",
    "comparePlans": "对比方案",
    "section": {
        "title": "定价",
        "lead": "TablePro 开源且可免费使用。付费方案增加可选功能。"
    },
    "matrix": {
        "caption": "各方案包含的功能",
        "feature": "功能",
        "groups": {
            "starter": "Pro 和 Team 包含",
            "team": "Team 包含",
            "all": "所有方案包含"
        },
        "macs": "电脑台数",
        "macsFree": "无需许可证",
        "macsStarter": {
            "one": "1 人 {count} 台（Mac、Windows 或 Linux）",
            "other": "1 人最多 {count} 台（Mac、Windows 或 Linux）"
        },
        "macsTeam": {
            "one": "每人 {count} 台（Mac、Windows 或 Linux）",
            "other": "每人最多 {count} 台（Mac、Windows 或 Linux）"
        },
        "everythingElse": "应用中的其他所有功能",
        "everythingElseDetail": "所有受支持的引擎、SQL 编辑器、AI 助手、MCP 服务器和 Safe Mode",
        "iphoneNote": "iPhone 和 iPad 应用没有付费功能，iCloud Sync 在该应用中免费。若要与 Mac 同步，Mac 需要 Pro 或 Team。"
    },
    "regional": {
        "note": "您所在国家或地区（{country}）的价格：结账时享受 {percent}% 折扣。",
        "listPrice": "原价 {price}"
    },
    "discount": {
        "summary": "有优惠码？",
        "label": "优惠码",
        "apply": "应用优惠码",
        "checking": "正在验证优惠码…",
        "percent": "优惠码有效：结账时享受 {amount}% 折扣。",
        "fixed": "优惠码有效：结账时减免 {amount}。",
        "accepted": "优惠码有效，结账时生效。",
        "invalid": "此优惠码无效或已过期。"
    },
    "checkout": {
        "failed": "无法打开结账页面，请重试。",
        "planUnavailable": "此方案暂未开售。请选择其他计费周期，或稍后重试。",
        "seats": "请选择 {min} 到 {max} 个席位，然后重试。",
        "seatsFewer": "请减少席位数量，然后重试。"
    },
    "offers": {
        "name": "{plan}，{cycle}",
        "seat": "席位"
    }
} satisfies Messages['pricing'];
