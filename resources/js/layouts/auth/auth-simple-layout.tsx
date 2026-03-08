import { Link } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';

interface AuthLayoutProps {
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: PropsWithChildren<AuthLayoutProps>) {
    return (
        <div className="flex min-h-screen w-full overflow-hidden bg-white font-sans antialiased">
            {/* LEFT PANEL: Big Branding */}
            <div className="relative hidden w-[55%] items-center justify-center border-r border-slate-100 bg-slate-50 lg:flex">
                <div className="relative z-10 text-center">
                    <div className="mb-12 inline-flex h-80 w-80 items-center justify-center rounded-[3rem] border border-slate-200 bg-white shadow-2xl">
                        <span className="text-[15rem] leading-[0.8] font-black tracking-tighter text-blue-600 italic">
                            N
                        </span>
                    </div>
                    <h1 className="mb-6 text-8xl font-black tracking-tighter text-slate-900 uppercase italic">
                        Neaktep
                    </h1>
                    <p className="text-3xl font-bold tracking-tighter text-slate-400 uppercase italic">
                        Precision Management for <br />
                        Modern Enterprises.
                    </p>
                </div>
            </div>

            {/* RIGHT PANEL: Form Container */}
            <div className="flex flex-1 flex-col items-center justify-center bg-white px-10">
                <div className="w-full max-w-md">
                    <div className="flex flex-col gap-8">
                        <div className="flex flex-col items-center gap-4 text-center">
                            <Link
                                href="/"
                                className="flex flex-col items-center gap-2"
                            >
                                <div className="flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-600 shadow-lg">
                                    <span className="text-4xl font-black text-white italic">
                                        N
                                    </span>
                                </div>
                            </Link>

                            <div className="space-y-2">
                                <h1 className="text-4xl font-black tracking-tight text-slate-900 uppercase italic">
                                    {title}
                                </h1>
                                <p className="text-sm font-medium text-slate-400">
                                    {description}
                                </p>
                            </div>
                        </div>
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
