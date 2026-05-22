<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iPhone 17 Pro - Apple</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-black: #000000;
            --pure-white: #ffffff;
            --off-white: #f5f5f7;
            --gray-90: #1d1d1f;
            --gray-50: #86868b;
            --accent-blue: #0071e3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-black);
            color: var(--pure-white);
            line-height: 1.47059;
            font-weight: 400;
            letter-spacing: -.022em;
            overflow-x: hidden;
        }

        /* Pro Display Navigation */
        nav {
            height: 44px;
            background: rgba(0, 0, 0, 0.85);
            backdrop-filter: saturate(180%) blur(20px);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 34px;
            font-size: 12px;
            border-bottom: 1px solid #333;
        }

        nav a { color: var(--off-white); text-decoration: none; opacity: 0.8; transition: opacity 0.2s; }
        nav a:hover { opacity: 1; }

        /* Typography */
        .headline { font-size: 56px; line-height: 1.07143; font-weight: 600; letter-spacing: -.005em; }
        .subhead { font-size: 28px; line-height: 1.10722; font-weight: 400; letter-spacing: .004em; color: var(--off-white); margin-top: 6px; }
        .feature-head { font-size: 40px; font-weight: 600; line-height: 1.1; color: var(--pure-white); }
        .callout { font-size: 21px; color: var(--gray-50); font-weight: 400; margin-top: 15px; }

        /* General Layout */
        .section-container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 120px 22px;
        }

        .cta-links { margin-top: 24px; font-size: 21px; }
        .cta-links a { color: var(--accent-blue); text-decoration: none; margin-right: 30px; transition: text-decoration 0.2s;}
        .cta-links a:hover { text-decoration: underline; }

        /* SECTION 1: HERO - iPhone 17 Pro */
        .hero {
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding-top: 60px;
            position: relative;
        }

        /* CSS-rendered iPhone Silhouette */
        .iphone-frame {
            width: 320px;
            height: 650px;
            background: linear-gradient(135deg, #1d1d1f 0%, #3a3a3c 50%, #1d1d1f 100%);
            border-radius: 54px;
            position: relative;
            box-shadow: 0 50px 100px -20px rgba(0,0,0,0.8), 
                        0 30px 60px -30px rgba(0,0,0,0.5),
                        inset 0 0 4px 1px rgba(255,255,255,0.1);
            margin-top: 60px;
        }

        .iphone-screen {
            position: absolute;
            top: 12px; left: 12px; right: 12px; bottom: 12px;
            background: radial-gradient(circle at 70% 30%, #512da8 0%, #1a1a1c 60%);
            border-radius: 44px;
            overflow: hidden;
        }

        .dynamic-island {
            width: 110px; height: 28px;
            background: #000;
            border-radius: 20px;
            margin: 15px auto;
        }

        /* SECTION 2: MacBook Pro (Horizontal Flow) */
        .mac-section { background: var(--off-white); color: var(--bg-black); }
        
        .mac-flow {
            display: flex;
            align-items: center;
            gap: 60px;
        }

        .mac-text { flex: 1; }
        .mac-text h2 { color: var(--gray-90); }
        
        /* CSS-rendered MacBook Silhouette */
        .macbook-frame {
            width: 600px;
            height: 380px;
            background: linear-gradient(180deg, #c3c3c3 0%, #d5d5d5 10px, #b1b1b1 100%);
            border-radius: 12px 12px 2px 2px;
            position: relative;
            box-shadow: 0 40px 80px -20px rgba(0,0,0,0.2);
        }

        .macbook-screen {
            position: absolute;
            top: 15px; left: 15px; right: 15px; bottom: 35px;
            background: linear-gradient(200deg, #2196f3, #e91e63);
            border-radius: 4px;
        }
        
        .macbook-base {
            width: 660px;
            height: 14px;
            background: #a1a1a1;
            border-radius: 0 0 10px 10px;
            position: absolute;
            bottom: -14px;
            left: -30px;
        }

        /* SECTION 3: M5 Chip (Grid Structure) */
        .m5-section { padding: 100px 0; background: #000; text-align: center;}
        
        .m5-graphic {
            width: 140px; height: 140px;
            background: linear-gradient(135deg, #222, #000);
            border: 2px solid #333;
            border-radius: 24px;
            margin: 0 auto 40px;
            display: flex; justify-content: center; align-items: center;
            font-size: 40px; font-weight: 600;
            color: #fff;
            box-shadow: 0 0 30px rgba(100,100,100,0.3);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 80px;
        }
        
        .grid-card {
            background: var(--gray-90);
            padding: 40px;
            border-radius: 24px;
            text-align: left;
        }

        /* Gradient Highlight */
        .highlight-blue {
            background: linear-gradient(90deg, #2997ff, #7fccff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        footer {
        background: #f5f5f7;
        color: #6e6e73;
        padding: 50px 22px;
        font-size: 12px;
        line-height: 1.3;
    }

    .footer-content {
        max-width: 1000px;
        margin: 0 auto;
    }

    .footer-notes {
        border-bottom: 1px solid #d2d2d7;
        padding-bottom: 20px;
        margin-bottom: 20px;
    }

    .footer-notes p {
        margin-bottom: 10px;
    }

    .footer-links {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 40px;
    }

    .link-column h4 {
        color: #1d1d1f;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .link-column ul {
        list-style: none;
    }

    .link-column ul li {
        margin-bottom: 8px;
    }

    .link-column ul li a {
        color: #424245;
        text-decoration: none;
        transition: color 0.2s;
    }

    .link-column ul li a:hover {
        color: #000;
        text-decoration: underline;
    }

    .footer-legal {
        padding-top: 20px;
        border-top: 1px solid #d2d2d7;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .legal-links a {
        color: #424245;
        text-decoration: none;
        margin-right: 15px;
    }

    @media (max-width: 768px) {
        .footer-links { grid-template-columns: repeat(2, 1fr); }
        .footer-legal { flex-direction: column; align-items: flex-start; gap: 15px; }
    }

        @media (max-width: 768px) {
            .headline { font-size: 40px; }
            .mac-flow { flex-direction: column-reverse; text-align: center; }
            .macbook-frame { width: 100%; height: 250px; }
            .macbook-base { width: 106%; left: -3%; }
        }
        /* Dark Product Theme */
.product-hero-dark {
    background: radial-gradient(circle at center, #1a1a1c 0%, #000 100%);
    min-height: 100vh;
    padding-top: 100px;
    overflow: hidden;
    text-align: center;
}

.subhead-gradient {
    font-size: 28px;
    background: linear-gradient(90deg, #86868b, #fff, #86868b);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    font-weight: 600;
}

/* Luxury Buy Button */
.buy-button {
    background: #fff;
    color: #000 !important;
    padding: 12px 28px;
    border-radius: 980px;
    font-weight: 600;
    text-decoration: none;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: inline-block;
}

.buy-button:hover { transform: scale(1.05); }

.price-tag {
    display: block;
    margin-top: 15px;
    color: #86868b;
    font-size: 14px;
}

/* Bento Grid Design */
.bento-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    grid-auto-rows: 300px;
    gap: 20px;
    padding-bottom: 100px;
}

.bento-item {
    background: #161617;
    border: 1px solid #333;
    border-radius: 28px;
    padding: 40px;
    position: relative;
    overflow: hidden;
}

.bento-item.wide { grid-column: span 2; }
.bento-item.tall { grid-row: span 2; }

.bento-info h3 {
    font-size: 24px;
    margin-bottom: 10px;
}

.bento-info p {
    color: #86868b;
    font-size: 17px;
}

/* Glassmorphism chip effect */
.chip-visual {
    position: absolute;
    bottom: -20px;
    right: 20px;
    font-size: 100px;
    font-weight: 800;
    color: #fff;
    opacity: 0.05;
}
    </style>
</head>
<body>

@include('component.nav')
@section('main')
@show
@include('component.footer') 
</body>
</html>
