import { useEffect, useRef, type CSSProperties, type ReactNode } from 'react';
import AssetSlot from '@/components/ui/asset-slot';
import { cn } from '@/lib/utils';

interface Device {
    id: string;
    slot: ReactNode;
    // Left and width in percent of the stage's width, top in percent of its height, phone first, then from 768px.
    place: string;
    depth: number;
    delay: number;
}

// Back to front, on one baseline from 768px, left to right in the platform order. On a phone the Windows and Linux
// laptops stand in a row behind the others.
const DEVICES: Device[] = [
    {
        id: 'home-hero-linux',
        slot: <AssetSlot id="home-hero-linux" sizes="(min-width: 1280px) 432px, (min-width: 768px) 36vw, 47vw" caption={false} className="hero-device" />,
        place: 'left-[49.2%] top-0 w-[50.8%] md:left-[55.26%] md:w-[35.53%]',
        depth: 0.4,
        delay: 40,
    },
    {
        id: 'home-hero-windows',
        slot: <AssetSlot id="home-hero-windows" sizes="(min-width: 1280px) 510px, (min-width: 768px) 42vw, 61vw" caption={false} className="hero-device" />,
        place: 'left-0 top-[3.6%] w-[65.9%] md:left-[33.22%] md:top-[22.1%] md:w-[41.94%]',
        depth: 0.55,
        delay: 80,
    },
    {
        id: 'home-hero-mac',
        slot: <AssetSlot id="home-hero-mac" sizes="(min-width: 1280px) 530px, (min-width: 768px) 44vw, 60vw" caption={false} className="hero-device" />,
        place: 'left-0 top-[48.6%] w-[64.8%] md:top-[10.8%] md:w-[43.59%]',
        depth: 0.7,
        delay: 140,
    },
    {
        id: 'home-hero-ipad',
        slot: <AssetSlot id="home-hero-ipad" sizes="(min-width: 1280px) 220px, (min-width: 768px) 19vw, 30vw" caption={false} className="hero-device" />,
        place: 'left-[61.2%] top-[45.1%] w-[32.4%] md:left-[80.59%] md:top-[21.1%] md:w-[18.09%]',
        depth: 1.1,
        delay: 260,
    },
    {
        id: 'home-hero-iphone',
        slot: <AssetSlot id="home-hero-iphone" sizes="(min-width: 1280px) 86px, (min-width: 768px) 7.4vw, 11vw" caption={false} className="hero-device" />,
        place: 'left-[88.8%] top-[70.1%] w-[11.2%] md:left-[92.93%] md:top-[51.3%] md:w-[7.07%]',
        depth: 1.5,
        delay: 380,
    },
];

// Five real captures, each in its device's frame, on one baseline. They settle in once on load, and under a fine
// pointer they drift a few pixels apart as it moves; reduced motion stops both.
export default function HeroDevices({ className }: { className?: string }) {
    const stage = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const el = stage.current;

        if (el === null || !matchMedia('(pointer: fine)').matches || matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        const layers = [...el.querySelectorAll<HTMLElement>('[data-depth]')];
        const move = (event: PointerEvent): void => {
            const box = el.getBoundingClientRect();
            const x = (event.clientX - box.left) / box.width - 0.5;
            const y = (event.clientY - box.top) / box.height - 0.5;

            for (const layer of layers) {
                const depth = Number(layer.dataset.depth);
                layer.style.transform = `translate3d(${(-x * 18 * depth).toFixed(1)}px, ${(-y * 12 * depth).toFixed(1)}px, 0)`;
            }
        };
        const leave = (): void => layers.forEach((layer) => (layer.style.transform = ''));

        el.addEventListener('pointermove', move);
        el.addEventListener('pointerleave', leave);

        return () => {
            el.removeEventListener('pointermove', move);
            el.removeEventListener('pointerleave', leave);
        };
    }, []);

    return (
        <div ref={stage} className={cn('relative aspect-[358/276] w-full md:aspect-[1216/364]', className)}>
            {DEVICES.map((device) => (
                <div
                    key={device.id}
                    data-depth={device.depth}
                    style={{ '--settle-delay': `${device.delay}ms` } as CSSProperties}
                    className={cn('absolute transition-transform duration-700 ease-[cubic-bezier(.2,.7,.2,1)]', device.place)}
                >
                    {device.slot}
                </div>
            ))}
        </div>
    );
}
