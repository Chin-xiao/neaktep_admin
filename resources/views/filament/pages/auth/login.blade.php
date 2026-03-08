<div class="neaktep-auth-wrapper">
    <div class="brand-side">
        <div class="overlay-gradient"></div>
        <img class="bg-image" src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=2000" alt="Office">

        <div class="brand-content animate-in">
            <div class="big-n-box">
                <span class="n-letter">N</span>
            </div>
            <h1 class="brand-title">Neaktep</h1>
            <div class="brand-divider"></div>
            <p class="brand-tagline">Precision Management for <br>Modern Enterprises.</p>
        </div>
    </div>

    <div class="form-side">
        <div class="theme-toggle-wrapper">
            @if (filament()->hasDarkMode())
                <x-filament-panels::theme-switcher />
            @endif
        </div>

        <div class="login-container animate-fade-in">
            <div class="mobile-logo lg:hidden">
                <div class="mobile-n">N</div>
                <h2>Neaktep</h2>
            </div>

            <div class="header-section">
                <h3>Admin Login</h3>
                <p>Enterprise Secure Access Portal</p>
            </div>

            <div class="glass-card-wrapper">
                <div class="glow-bg"></div>
                <div class="glass-card">
                    <x-filament-panels::form wire:submit="authenticate">
                        <div class="filament-form-container">
                            {{ $this->form }}
                        </div>

                        <div class="action-wrapper">
                            <button type="submit" class="submit-btn">
                                <span>Login to Dashboard</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="btn-icon" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </div>
                    </x-filament-panels::form>
                </div>
            </div>

            <footer class="footer">
                &copy; {{ date('Y') }} Neaktep Enterprise &bull; Secure Systems
            </footer>
        </div>
    </div>

    <style>
        /* BASE WRAPPER */
        .neaktep-auth-wrapper {
            display: flex;
            min-height: 100vh;
            width: 100%;
            background: #ffffff;
            font-family: 'Inter', sans-serif;
        }

        /* LEFT SIDE - BRANDING */
        .brand-side {
            position: relative;
            display: none;
            width: 55%;
            background: #0f172a;
            overflow: hidden;
            align-items: center;
            justify-content: center;
        }
        @media (min-width: 1024px) { .brand-side { display: flex; } }

        .bg-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.3;
            transform: scale(1.1);
        }

        .overlay-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.4), transparent, rgba(15, 23, 42, 0.9));
            z-index: 1;
        }

        .brand-content {
            position: relative;
            z-index: 10;
            text-align: center;
        }

        .big-n-box {
            display: inline-flex;
            width: 18rem;
            height: 18rem;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 4rem;
            align-items: center;
            justify-content: center;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.5);
            margin-bottom: 3rem;
        }

        .n-letter {
            color: #ffffff;
            font-size: 12rem;
            font-weight: 900;
            font-style: italic;
            line-height: 1;
        }

        .brand-title {
            color: white;
            font-size: 6rem;
            font-weight: 900;
            text-transform: uppercase;
            font-style: italic;
            letter-spacing: -0.05em;
            margin-bottom: 1.5rem;
        }

        .brand-divider {
            height: 6px;
            width: 100px;
            background: #2563eb;
            margin: 0 auto 2.5rem;
            border-radius: 99px;
        }

        .brand-tagline {
            color: #bfdbfe;
            font-size: 1.8rem;
            font-weight: 500;
            letter-spacing: 0.05em;
        }

        /* RIGHT SIDE - FORM */
        .form-side {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 2rem;
            position: relative;
        }

        .theme-toggle-wrapper {
            position: absolute;
            top: 2rem;
            right: 2.5rem;
        }

        .login-container {
            width: 100%;
            max-width: 480px;
        }

        .header-section {
            text-align: center;
            margin-bottom: 3rem;
        }
        @media (min-width: 1024px) { .header-section { text-align: left; } }

        .header-section h3 {
            font-size: 3.5rem;
            font-weight: 900;
            font-style: italic;
            text-transform: uppercase;
            color: #1e293b;
            letter-spacing: -0.02em;
        }

        .header-section p {
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        /* GLASS CARD STYLING */
        .glass-card-wrapper {
            position: relative;
        }

        .glow-bg {
            position: absolute;
            inset: -10px;
            background: linear-gradient(to right, #2563eb, #10b981);
            filter: blur(40px);
            opacity: 0.1;
            border-radius: 4rem;
        }

        .glass-card {
            position: relative;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 3.5rem;
            padding: 3.5rem;
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.05);
        }

        /* FORM OVERRIDES */
        .filament-form-container {
            margin-bottom: 2.5rem;
        }

        /* Target Filament labels */
        .fi-fo-field-wrp-label label {
            font-size: 0.75rem !important;
            font-weight: 800 !important;
            text-transform: uppercase !important;
            font-style: italic !important;
            letter-spacing: 0.15em !important;
            color: #94a3b8 !important;
        }

        /* SUBMIT BUTTON */
        .submit-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            background: #0f172a;
            color: white;
            padding: 1.5rem;
            border-radius: 1.5rem;
            font-weight: 900;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            transition: all 0.3s ease;
            box-shadow: 0 20px 40px -10px rgba(0,0,0,0.3);
        }

        .submit-btn:hover {
            background: #1e293b;
            transform: translateY(-2px);
            box-shadow: 0 25px 50px -10px rgba(0,0,0,0.4);
        }

        .btn-icon {
            width: 1.5rem;
            height: 1.5rem;
            transition: transform 0.3s ease;
        }

        .submit-btn:hover .btn-icon {
            transform: translateX(5px);
        }

        .footer {
            margin-top: 3rem;
            text-align: center;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.3em;
            color: #cbd5e1;
        }

        /* ANIMATIONS */
        .animate-in { animation: slideUp 1s cubic-bezier(0.2, 0.8, 0.2, 1) forwards; }
        .animate-fade-in { animation: fadeIn 1s ease-out forwards; }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</div>
