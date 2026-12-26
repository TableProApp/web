import type { Messages } from '../../types.ts';

export default {
    currency: {
        pattern: '{amount} US$',
        decimal: ',',
        group: '.',
    },
    cycles: {
        legend: 'Chu kỳ thanh toán',
        monthly: 'Theo tháng',
        yearly: 'Theo năm',
        lifetime: 'Mua một lần',
    },
    captions: {
        monthly: 'Tự động gia hạn mỗi tháng cho tới khi bạn hủy.',
        yearly: 'Tự động gia hạn mỗi năm cho tới khi bạn hủy. Rẻ hơn {percent}% so với trả theo tháng trong một năm.',
        yearlyByTier: 'Tự động gia hạn mỗi năm cho tới khi bạn hủy. So với trả theo tháng trong một năm, gói Pro rẻ hơn {starterPercent}%, gói Team rẻ hơn {teamPercent}%.',
        lifetime: 'Trả một lần. Bao gồm mọi bản cập nhật và mọi tính năng Pro mới.',
    },
    tiers: {
        free: {
            name: 'Miễn phí',
            description: 'Công cụ cơ sở dữ liệu cơ bản, không có thời gian dùng thử.',
            activation: 'Không cần đăng ký để dùng ứng dụng.',
            includesTitle: 'Bao gồm',
            includes: ['Mọi engine được hỗ trợ', 'SQL editor và data grid', 'Trợ lý AI và MCP server', 'Safe Mode', 'Ứng dụng cho iPhone và iPad'],
        },
        starter: {
            name: 'Pro',
            description: 'Các tính năng trả phí, cho một người.',
            activation: {
                other: 'Một người, tối đa {count} máy tính, Mac, Windows hoặc Linux.',
            },
            includesTitle: 'Mọi thứ trong gói Miễn phí, cộng thêm',
            cta: 'Mua gói Pro',
        },
        team: {
            name: 'Team',
            description: 'Pro cho mọi người, cùng connection dùng chung.',
            activation: {
                other: 'Một người mỗi seat, tối đa {count} máy tính, Mac, Windows hoặc Linux.',
            },
            includesTitle: 'Mọi thứ trong gói Pro, cộng thêm',
            cta: 'Mua gói Team',
            subscriptionOnly: 'Gói Team bán theo tháng hoặc theo năm.',
        },
        selfHosted: {
            name: 'Enterprise Self-Hosted',
            description: 'Server sync của TablePro trên hạ tầng của chính bạn, đăng nhập qua identity provider của công ty. {price} mỗi seat mỗi năm, tối thiểu {min} seat. <link>Giá và điều khoản</link>',
            cta: 'Yêu cầu dùng thử',
        },
        enterprise: {
            name: 'Enterprise',
            description: 'Đăng nhập bằng tài khoản công ty, policy bắt buộc, audit log, MDM.',
            cta: 'Liên hệ',
        },
    },
    units: {
        starter: {
            monthly: 'mỗi tháng',
            yearly: 'mỗi năm',
            lifetime: 'trả một lần',
        },
        team: {
            monthly: 'mỗi seat, mỗi tháng',
            yearly: 'mỗi seat, mỗi tháng, trả theo năm',
        },
    },
    seats: {
        label: 'Số seat',
        noun: 'số seat',
        minimum: 'Tối thiểu {min} seat.',
        bounds: 'Tối thiểu {min} seat, tối đa {max} seat.',
        clamped: {
            min: 'Đã đổi thành mức tối thiểu là {min} seat.',
            max: 'Đã đổi thành mức tối đa là {max} seat.',
        },
        total: {
            monthly: { other: '{count} seat: {total} mỗi tháng' },
            yearly: { other: '{count} seat: {total} mỗi năm' },
        },
    },
    prioritySupport: {
        name: 'Hỗ trợ ưu tiên',
        detail: {
            other: 'Email của khách hàng gói Team được trả lời trước, trong vòng {count} ngày làm việc.',
        },
    },
    allFeatures: 'Tất cả tính năng trả phí',
    refund: {
        other: 'Pro và Team: hoàn tiền trong vòng {count} ngày kể từ lần mua hoặc gia hạn (<link>chính sách hoàn tiền</link>).',
    },
    finePrint: 'Giá tính bằng USD; {merchant} cộng thuế bán hàng hoặc VAT khi thanh toán.',
    comparePlans: 'So sánh các gói',
    section: {
        title: 'Bảng giá',
        lead: 'TablePro là phần mềm mã nguồn mở, dùng miễn phí. Các gói trả phí bổ sung một số tính năng tùy chọn.',
    },
    matrix: {
        caption: 'Những gì mỗi gói có',
        feature: 'Tính năng',
        groups: {
            starter: 'Có trong Pro và Team',
            team: 'Có trong Team',
            all: 'Có trong mọi gói',
        },
        macs: 'Số máy tính',
        macsFree: 'Không cần license',
        macsStarter: { other: 'Tối đa {count} cho một người, Mac, Windows hoặc Linux' },
        macsTeam: { other: 'Tối đa {count} mỗi người, Mac, Windows hoặc Linux' },
        everythingElse: 'Mọi phần còn lại của ứng dụng',
        everythingElseDetail: 'Mọi engine được hỗ trợ, SQL editor, trợ lý AI, MCP server và Safe Mode',
        iphoneNote: 'Ứng dụng cho iPhone và iPad không có tính năng trả phí. Trên iPhone và iPad, iCloud Sync miễn phí; muốn đồng bộ với máy Mac thì máy Mac cần gói Pro hoặc Team.',
    },
    regional: {
        note: 'Giá cho quốc gia của bạn ({country}): giảm {percent}%, áp dụng khi thanh toán.',
        listPrice: 'Giá gốc {price}',
    },
    discount: {
        summary: 'Có mã giảm giá?',
        label: 'Mã giảm giá',
        apply: 'Áp dụng mã',
        checking: 'Đang kiểm tra mã…',
        percent: 'Mã hợp lệ: giảm {amount}%, áp dụng khi thanh toán.',
        fixed: 'Mã hợp lệ: giảm {amount}, áp dụng khi thanh toán.',
        accepted: 'Mã hợp lệ, áp dụng khi thanh toán.',
        invalid: 'Mã giảm giá không hợp lệ hoặc đã hết hạn.',
    },
    checkout: {
        failed: 'Không mở được trang thanh toán. Hãy thử lại.',
        planUnavailable: 'Gói này hiện chưa mở bán. Hãy chọn chu kỳ thanh toán khác hoặc thử lại sau.',
        seats: 'Hãy chọn từ {min} đến {max} seat rồi thử lại.',
        seatsFewer: 'Hãy chọn ít seat hơn rồi thử lại.',
    },
    offers: {
        name: '{plan}, {cycle}',
        seat: 'seat',
    },
} satisfies Messages['pricing'];
