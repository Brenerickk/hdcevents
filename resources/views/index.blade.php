@extends('layouts.guest')

@section('title', 'Home - Gestor X PDV')

@section('content')
    <!-- NAVBAR MINIMALISTA -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: transparent; border-bottom: none; padding: 1rem 0; width: 100%;">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto; padding: 0 2rem;">
        </div>
    </nav>

    <!-- HERO SECTION - MINIMALISTA E MODERNO -->
    <section class="hero" style="display: flex; align-items: center; justify-content: center; min-height: 100vh; position: relative; overflow: hidden; padding: 3rem 2rem;">
        <!-- Fundo animado -->
        <div style="position: absolute; top: -50%; right: -50%; width: 800px; height: 800px; background: radial-gradient(circle, rgba(56, 189, 248, 0.1), transparent 70%); border-radius: 50%; animation: float 6s ease-in-out infinite;"></div>
        <div style="position: absolute; bottom: -30%; left: -30%; width: 600px; height: 600px; background: radial-gradient(circle, rgba(129, 140, 248, 0.05), transparent 70%); border-radius: 50%; animation: float 8s ease-in-out infinite reverse;"></div>

        <div class="container-fluid" style="position: relative; z-index: 2; text-align: center; padding: 0 2rem; max-width: 1000px; margin: 0 auto;">
            <!-- Logo GX Grande -->
            <div style="margin: clamp(40px, 10vw, 80px) auto clamp(40px, 8vw, 60px);" data-aos="zoom-in">
                <div style="
                    width: clamp(80px, 30vw, 120px);
                    height: clamp(80px, 30vw, 120px);
                    margin: 0 auto;
                    background: linear-gradient(135deg, #38bdf8, #818cf8);
                    border-radius: 20px;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: clamp(40px, 15vw, 60px);
                    font-weight: 900;
                    color: white;
                    box-shadow: 0 20px 60px rgba(56, 189, 248, 0.2);
                    backdrop-filter: blur(10px);
                    transition: all 0.3s ease;
                " onmouseover="this.style.transform='scale(1.1) rotate(5deg)'; this.style.boxShadow='0 30px 80px rgba(56, 189, 248, 0.4)'" onmouseout="this.style.transform='scale(1) rotate(0deg)'; this.style.boxShadow='0 20px 60px rgba(56, 189, 248, 0.2)'">
                    GX
                </div>
            </div>

            <!-- Título Principal -->
            <h1 style="
                font-size: clamp(2rem, 8vw, 3.5rem);
                font-weight: 900;
                letter-spacing: -2px;
                margin-bottom: clamp(15px, 3vw, 20px);
                line-height: 1.1;
                color: #000000;
            " data-aos="fade-up">
                Gestor X
            </h1>

            <!-- Subtítulo -->
            <p style="
                font-size: clamp(0.9rem, 3vw, 1.3rem);
                color: var(--text-muted);
                margin-bottom: clamp(30px, 8vw, 50px);
                max-width: 90%;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.6;
                padding: 0 1rem;
            " data-aos="fade-up" data-aos-delay="100">
                O sistema PDV que une <span style="color: var(--accent-color); font-weight: 600;">simplicidade</span> com <span style="color: var(--accent-color); font-weight: 600;">inteligência</span>
            </p>

            <!-- CTA Buttons -->
            <div style="display: flex; gap: clamp(10px, 3vw, 20px); justify-content: center; flex-wrap: wrap; margin-bottom: clamp(40px, 10vw, 80px); padding: 0 1rem;" data-aos="fade-up" data-aos-delay="200">
                <a href="{{ route('login') }}" class="btn-acessar" style="
                    padding: clamp(12px, 3vw, 16px) clamp(24px, 6vw, 40px);
                    background: linear-gradient(135deg, #38bdf8, #3b82f6);
                    color: white;
                    border: none;
                    border-radius: 10px;
                    font-weight: 600;
                    font-size: clamp(0.9rem, 2.5vw, 1rem);
                    cursor: pointer;
                    text-decoration: none;
                    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                    box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3);
                    display: inline-flex;
                    align-items: center;
                    gap: clamp(6px, 1.5vw, 10px);
                    white-space: nowrap;
                " onmouseover="this.style.transform='translateY(-4px) scale(1.05)'; this.style.boxShadow='0 20px 60px rgba(56, 189, 248, 0.6)'; this.style.background='linear-gradient(135deg, #0ea5e9, #2563eb)'" onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 30px rgba(56, 189, 248, 0.3)'; this.style.background='linear-gradient(135deg, #38bdf8, #3b82f6)'">
                    <i class="fas fa-sign-in-alt"></i> <span>Acessar</span>
                </a>
                <a href="{{ route('register') }}" class="btn-registrar" style="
                    padding: clamp(12px, 3vw, 16px) clamp(24px, 6vw, 40px);
                    background: transparent;
                    color: var(--accent-color);
                    border: 2px solid var(--accent-color);
                    border-radius: 10px;
                    font-weight: 600;
                    font-size: clamp(0.9rem, 2.5vw, 1rem);
                    cursor: pointer;
                    text-decoration: none;
                    transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
                    display: inline-flex;
                    align-items: center;
                    gap: clamp(6px, 1.5vw, 10px);
                    white-space: nowrap;
                " onmouseover="this.style.background='rgba(56, 189, 248, 0.2)'; this.style.transform='translateY(-4px) scale(1.05)'; this.style.color='#0ea5e9'; this.style.borderColor='#0ea5e9'; this.style.boxShadow='0 15px 40px rgba(56, 189, 248, 0.3)'" onmouseout="this.style.background='transparent'; this.style.transform='translateY(0) scale(1)'; this.style.color='var(--accent-color)'; this.style.borderColor='var(--accent-color)'; this.style.boxShadow='none'">
                    <i class="fas fa-user-plus"></i> <span>Registrar</span>
                </a>
            </div>

            <!-- Features Inline -->
            <div style="
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(clamp(150px, 30vw, 200px), 1fr));
                gap: clamp(20px, 5vw, 30px);
                margin-top: clamp(50px, 10vw, 100px);
                padding: clamp(40px, 8vw, 60px) 1rem 0 1rem;
                border-top: 1px solid rgba(255, 255, 255, 0.1);
                max-width: 95%;
                margin-left: auto;
                margin-right: auto;
            ">
                <div style="text-align: center; padding: 0 1rem;" data-aos="fade-up" data-aos-delay="300">
                    <div style="
                        background: rgba(56, 189, 248, 0.1);
                        border: 1px solid rgba(56, 189, 248, 0.2);
                        border-radius: 15px;
                        padding: 20px;
                        transition: all 0.3s ease;
                        backdrop-filter: blur(5px);
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        min-height: 200px;
                    " onmouseover="this.style.background='rgba(56, 189, 248, 0.2)'; this.style.borderColor='rgba(56, 189, 248, 0.4)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(56, 189, 248, 0.1)'; this.style.borderColor='rgba(56, 189, 248, 0.2)'; this.style.transform='translateY(0)'">
                        <div style="
                            font-size: clamp(2rem, 6vw, 2.5rem);
                            color: var(--accent-color);
                            margin-bottom: 15px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-box"></i>
                        </div>
                        <h5 style="color: #000000; font-weight: 600; margin: 0 0 8px 0; font-size: clamp(0.9rem, 2vw, 1rem);">Estoque Inteligente</h5>
                        <p style="color: var(--text-muted); font-size: clamp(0.8rem, 1.8vw, 0.9rem); margin: 0;">Alertas automáticos de reposição</p>
                    </div>
                </div>

                <div style="text-align: center; padding: 0 1rem;" data-aos="fade-up" data-aos-delay="400">
                    <div style="
                        background: rgba(56, 189, 248, 0.1);
                        border: 1px solid rgba(56, 189, 248, 0.2);
                        border-radius: 15px;
                        padding: 20px;
                        transition: all 0.3s ease;
                        backdrop-filter: blur(5px);
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        min-height: 200px;
                    " onmouseover="this.style.background='rgba(56, 189, 248, 0.2)'; this.style.borderColor='rgba(56, 189, 248, 0.4)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(56, 189, 248, 0.1)'; this.style.borderColor='rgba(56, 189, 248, 0.2)'; this.style.transform='translateY(0)'">
                        <div style="
                            font-size: clamp(2rem, 6vw, 2.5rem);
                            color: var(--accent-color);
                            margin-bottom: 15px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h5 style="color: #000000; font-weight: 600; margin: 0 0 8px 0; font-size: clamp(0.9rem, 2vw, 1rem);">Relatórios em PDF</h5>
                        <p style="color: var(--text-muted); font-size: clamp(0.8rem, 1.8vw, 0.9rem); margin: 0;">Análise completa em tempo real</p>
                    </div>
                </div>

                <div style="text-align: center; padding: 0 1rem;" data-aos="fade-up" data-aos-delay="500">
                    <div style="
                        background: rgba(56, 189, 248, 0.1);
                        border: 1px solid rgba(56, 189, 248, 0.2);
                        border-radius: 15px;
                        padding: 20px;
                        transition: all 0.3s ease;
                        backdrop-filter: blur(5px);
                        display: flex;
                        flex-direction: column;
                        align-items: center;
                        justify-content: center;
                        min-height: 200px;
                    " onmouseover="this.style.background='rgba(56, 189, 248, 0.2)'; this.style.borderColor='rgba(56, 189, 248, 0.4)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(56, 189, 248, 0.1)'; this.style.borderColor='rgba(56, 189, 248, 0.2)'; this.style.transform='translateY(0)'">
                        <div style="
                            font-size: clamp(2rem, 6vw, 2.5rem);
                            color: var(--accent-color);
                            margin-bottom: 15px;
                            transition: all 0.3s ease;
                        " onmouseover="this.style.transform='scale(1.2)'" onmouseout="this.style.transform='scale(1)'">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h5 style="color: #000000; font-weight: 600; margin: 0 0 8px 0; font-size: clamp(0.9rem, 2vw, 1rem);">Notas Fiscais</h5>
                        <p style="color: var(--text-muted); font-size: clamp(0.8rem, 1.8vw, 0.9rem); margin: 0;">Emissão simplificada e rápida</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Minimalista -->
    <footer style="
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding: clamp(30px, 5vw, 50px) 2rem;
        text-align: center;
        color: var(--text-muted);
        font-size: clamp(0.8rem, 2vw, 0.9rem);
    ">
        <div class="container-fluid" style="max-width: 1200px; margin: 0 auto;">
            <p style="margin: 0;">&copy; 2026 Gestor X. Todos os direitos reservados.</p>
        </div>
    </footer>

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(20px); }
        }

        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 10px 30px rgba(56, 189, 248, 0.3); }
            50% { box-shadow: 0 15px 50px rgba(56, 189, 248, 0.6); }
        }

        .btn-acessar:active {
            transform: translateY(-2px) scale(0.98) !important;
        }

        .btn-registrar:active {
            transform: translateY(-2px) scale(0.98) !important;
        }

        /* Responsividade para telas pequenas */
        @media (max-width: 480px) {
            .hero {
                min-height: 100vh !important;
                padding: 2rem 1rem !important;
            }

            h1 {
                text-align: center;
                word-break: break-word;
            }

            .container-fluid {
                width: 100%;
            }
        }

        /* Tablet */
        @media (min-width: 481px) and (max-width: 768px) {
            .hero {
                padding: 2.5rem 2rem !important;
            }
        }

        /* Desktop */
        @media (min-width: 769px) {
            .hero {
                padding: 3rem 2rem !important;
            }
        }
    </style>
@endsection
