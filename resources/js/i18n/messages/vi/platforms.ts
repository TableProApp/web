import type { Messages } from '../../types.ts';

export default {
    requirement: {
        named: '{systems} {version} {releaseName} trở lên',
        unnamed: '{systems} {version} trở lên',
    },
    requires: 'Yêu cầu {requirement}',
    systemsJoiner: ' và ',
    architectures: {
        arm64: 'Apple silicon',
        x86_64: 'Intel',
        joiner: ' hoặc ',
    },
    chip: 'Chip trên máy Mac của bạn',
    app: {
        mac: 'ứng dụng Mac',
        ios: 'ứng dụng cho iPhone và iPad',
    },
    availability: {
        summary: 'Hiện có trên {deviceList}.',
    },
    free: 'Miễn phí, không có mua hàng trong ứng dụng',
    status: {
        released: 'Đã phát hành',
        prototype: 'Chỉ có bản prototype. Không có gì để cài đặt và không có ngày phát hành.',
        none: 'Không có bản cài đặt, và không có ngày phát hành.',
    },
    names: {
        linux: 'Linux',
        windows: 'Windows',
    },
    release: {
        badge: '{version}',
        badgeLabel: 'Có từ TablePro {version} cho Mac. Homebrew có thể vẫn cài bản cũ hơn.',
    },
    windows: {
        requirement: '{systems} {version} phiên bản {releaseName} trở lên',
    },
    linux: {
        requirement: {
            beta: '{name} (bản beta): {distributions}',
            stable: '{name}: {distributions}',
        },
    },
} satisfies Messages['platforms'];
