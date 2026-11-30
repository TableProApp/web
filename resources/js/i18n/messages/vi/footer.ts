import type { Messages } from '../../types.ts';

export default {
    heading: 'Liên kết',
    groups: {
        product: {
            title: 'Sản phẩm',
            features: 'Tính năng',
            databases: 'Cơ sở dữ liệu',
            integrations: 'Tích hợp',
            pricing: 'Bảng giá',
            teams: 'Cho nhóm',
            download: 'Tải về',
            compare: 'So sánh',
        },
        resources: {
            title: 'Tài nguyên',
            docs: 'Tài liệu (tiếng Anh)',
            changelog: 'Changelog (tiếng Anh)',
            blog: 'Blog',
            faq: 'Câu hỏi thường gặp',
            about: 'Giới thiệu',
            brand: 'Thương hiệu (tiếng Anh)',
            roadmap: 'Lộ trình (tiếng Anh)',
            source: 'Mã nguồn',
            reportBug: 'Báo lỗi',
        },
        support: {
            title: 'Hỗ trợ',
            account: 'Tài khoản',
            troubleshooting: 'Khắc phục sự cố (tiếng Anh)',
            email: 'Gửi email hỗ trợ',
            chat: 'Chat trực tuyến',
        },
        community: {
            title: 'Cộng đồng',
            discussions: 'GitHub Discussions',
            discord: 'Discord',
            x: 'X',
            telegram: 'Telegram',
            sponsor: 'Tài trợ TablePro',
        },
        legal: {
            title: 'Pháp lý',
            privacy: 'Quyền riêng tư',
            security: 'Bảo mật',
            terms: 'Điều khoản sử dụng',
            refund: 'Chính sách hoàn tiền',
            cookies: 'Cài đặt cookie',
        },
    },
    newsletter: {
        title: 'Ghi chú phát hành qua email',
        body: 'Thỉnh thoảng gửi ghi chú phát hành bằng tiếng Anh. Hủy đăng ký trong bất kỳ email nào.',
        note: 'Xác nhận đăng ký qua email. <link>Chính sách quyền riêng tư</link>',
        subscribers: {
            one: '{count} người đăng ký',
            other: '{count} người đăng ký',
        },
    },
    bottom: {
        copyright: '© {year} Đội ngũ TablePro. Mã nguồn theo giấy phép AGPLv3.',
    },
} satisfies Messages['footer'];
