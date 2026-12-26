import type { Messages } from '../../types.ts';

export default {
    "currency": {
        "pattern": "${amount}",
        "decimal": ".",
        "group": ","
    },
    "cycles": {
        "legend": "결제 주기",
        "monthly": "월간",
        "yearly": "연간",
        "lifetime": "일회성"
    },
    "captions": {
        "monthly": "취소할 때까지 매월 갱신됩니다.",
        "yearly": "취소할 때까지 매년 갱신됩니다. 월간 결제 12회보다 {percent}% 저렴합니다.",
        "yearlyByTier": "취소할 때까지 매년 갱신됩니다. 월간 결제 12회보다 Pro는 {starterPercent}%, Team은 {teamPercent}% 저렴합니다.",
        "lifetime": "한 번 결제하면 모든 업데이트와 새로운 Pro 기능이 포함됩니다."
    },
    "tiers": {
        "free": {
            "name": "무료",
            "description": "체험 기간 없이 사용하는 기본 데이터베이스 도구.",
            "activation": "가입 없이 앱을 사용할 수 있습니다.",
            "includesTitle": "포함 기능",
            "includes": [
                "지원하는 모든 엔진",
                "SQL 편집기 및 데이터 그리드",
                "AI 어시스턴트 및 MCP 서버",
                "Safe Mode",
                "iPhone 및 iPad 앱"
            ]
        },
        "starter": {
            "name": "Pro",
            "description": "한 사람을 위한 유료 기능.",
            "activation": {
                "one": "1명, Mac, Windows 또는 Linux 컴퓨터 {count}대.",
                "other": "1명, Mac, Windows 또는 Linux 컴퓨터 최대 {count}대."
            },
            "includesTitle": "무료 플랜의 모든 기능에 더해",
            "cta": "Pro 구매"
        },
        "team": {
            "name": "Team",
            "description": "모두를 위한 Pro, 그리고 공유 연결.",
            "activation": {
                "one": "좌석당 1명, Mac, Windows 또는 Linux 컴퓨터 {count}대.",
                "other": "좌석당 1명, Mac, Windows 또는 Linux 컴퓨터 최대 {count}대."
            },
            "includesTitle": "Pro의 모든 기능에 더해",
            "cta": "Team 구매",
            "subscriptionOnly": "Team은 월간 또는 연간으로만 판매합니다."
        },
        "selfHosted": {
            "name": "Enterprise Self-Hosted",
            "description": "TablePro 동기화 서버를 자체 인프라에서 운영하고, 회사의 ID 공급자로 로그인합니다. 좌석당 연 {price}, 최소 {min}석. <link>가격 및 조건</link>",
            "cta": "평가판 요청"
        },
        "enterprise": {
            "name": "Enterprise",
            "description": "회사 계정으로 로그인, 정책 적용, 감사 로그, MDM.",
            "cta": "문의하기"
        }
    },
    "units": {
        "starter": {
            "monthly": "월",
            "yearly": "연",
            "lifetime": "일회 결제"
        },
        "team": {
            "monthly": "좌석당 월",
            "yearly": "좌석당 월, 연간 청구"
        }
    },
    "seats": {
        "label": "좌석 수",
        "noun": "좌석 수",
        "minimum": "최소 {min}좌석.",
        "bounds": "최소 {min}좌석, 최대 {max}좌석.",
        "clamped": {
            "min": "최소인 {min}좌석으로 변경했습니다.",
            "max": "최대인 {max}좌석으로 변경했습니다."
        },
        "total": {
            "monthly": {
                "one": "{count}좌석: 월 {total}",
                "other": "{count}좌석: 월 {total}"
            },
            "yearly": {
                "one": "{count}좌석: 연 {total}",
                "other": "{count}좌석: 연 {total}"
            }
        }
    },
    "prioritySupport": {
        "name": "우선 지원",
        "detail": {
            "one": "Team 고객의 이메일을 우선 처리하며 영업일 기준 1일 이내에 답변합니다.",
            "other": "Team 고객의 이메일을 우선 처리하며 영업일 기준 {count}일 이내에 답변합니다."
        }
    },
    "allFeatures": "모든 유료 기능",
    "refund": {
        "one": "Pro와 Team은 구매 또는 갱신 후 {count}일 이내에 환불할 수 있습니다(<link>환불 정책</link>).",
        "other": "Pro와 Team은 구매 또는 갱신 후 {count}일 이내에 환불할 수 있습니다(<link>환불 정책</link>)."
    },
    "finePrint": "가격은 미국 달러 기준이며, {merchant}가 결제 시 판매세 또는 VAT를 더합니다.",
    "comparePlans": "플랜 비교",
    "section": {
        "title": "요금",
        "lead": "TablePro는 오픈 소스이며 무료로 사용할 수 있습니다. 유료 플랜은 선택 기능을 추가합니다."
    },
    "matrix": {
        "caption": "플랜별 포함 기능",
        "feature": "기능",
        "groups": {
            "starter": "Pro 및 Team 포함",
            "team": "Team 포함",
            "all": "모든 플랜 포함"
        },
        "macs": "컴퓨터 수",
        "macsFree": "라이선스 불필요",
        "macsStarter": {
            "one": "한 사람이 {count}대 (Mac, Windows 또는 Linux)",
            "other": "한 사람이 최대 {count}대 (Mac, Windows 또는 Linux)"
        },
        "macsTeam": {
            "one": "1인당 {count}대 (Mac, Windows 또는 Linux)",
            "other": "1인당 최대 {count}대 (Mac, Windows 또는 Linux)"
        },
        "everythingElse": "앱의 나머지 모든 기능",
        "everythingElseDetail": "지원하는 모든 엔진, SQL 편집기, AI 어시스턴트, MCP 서버 및 Safe Mode",
        "iphoneNote": "iPhone 및 iPad 앱에는 유료 기능이 없습니다. 해당 앱의 iCloud Sync는 무료이며, Mac과 동기화하려면 Mac에 Pro 또는 Team이 필요합니다."
    },
    "regional": {
        "note": "접속 국가({country}) 기준 가격: 결제 시 {percent}% 할인됩니다.",
        "listPrice": "정가 {price}"
    },
    "discount": {
        "summary": "할인 코드가 있나요?",
        "label": "할인 코드",
        "apply": "코드 적용",
        "checking": "코드 확인 중…",
        "percent": "코드가 적용되었습니다. 결제 시 {amount}% 할인됩니다.",
        "fixed": "코드가 적용되었습니다. 결제 시 {amount} 할인됩니다.",
        "accepted": "코드가 적용되었습니다. 결제 시 반영됩니다.",
        "invalid": "이 코드는 유효하지 않거나 만료되었습니다."
    },
    "checkout": {
        "failed": "결제 페이지를 열 수 없습니다. 다시 시도하세요.",
        "planUnavailable": "이 플랜은 지금 판매하지 않습니다. 다른 결제 주기를 선택하거나 나중에 다시 시도하세요.",
        "seats": "{min}~{max}좌석 사이로 선택한 후 다시 시도하세요.",
        "seatsFewer": "좌석 수를 줄인 후 다시 시도하세요."
    },
    "offers": {
        "name": "{plan}, {cycle}",
        "seat": "좌석"
    }
} satisfies Messages['pricing'];
