<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>TechShop — Каталог електроніки</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"/>
    <style>
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
        :root{
            --bg:#F9F9F9;
            --white:#FFFFFF;
            --text:#111111;
            --text2:#555555;
            --text3:#999999;
            --accent:#0066CC;
            --accent-h:#0055AA;
            --border:#E5E5E5;
            --radius:16px;
        }
        html{scroll-behavior:smooth;}
        body{font-family:'Inter',sans-serif;background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased;}

        /* NAV */
        nav{background:var(--white);border-bottom:1px solid var(--border);position:sticky;top:0;z-index:100;}
        .nav-inner{max-width:1240px;margin:0 auto;padding:0 24px;height:60px;display:flex;align-items:center;justify-content:space-between;gap:20px;}
        .logo{font-size:21px;font-weight:700;color:var(--text);text-decoration:none;letter-spacing:-0.5px;flex-shrink:0;}
        .logo span{color:var(--accent);}
        .nav-search{flex:1;max-width:440px;}
        .nav-search input{width:100%;padding:9px 16px;border-radius:10px;border:1px solid var(--border);background:var(--bg);font-size:14px;color:var(--text);font-family:'Inter',sans-serif;}
        .nav-search input:focus{outline:none;border-color:var(--accent);}
        .nav-ai-btn{background:var(--accent);color:#fff;padding:9px 20px;border-radius:10px;font-size:14px;font-weight:600;text-decoration:none;white-space:nowrap;transition:background .2s;}
        .nav-ai-btn:hover{background:var(--accent-h);}

        /* HERO */
        .hero{background:var(--white);border-bottom:1px solid var(--border);padding:56px 24px;}
        .hero-inner{max-width:1240px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:60px;align-items:center;}
        .hero-eyebrow{font-size:12px;font-weight:600;letter-spacing:2px;text-transform:uppercase;color:var(--accent);margin-bottom:14px;}
        .hero-title{font-size:clamp(34px,4vw,54px);font-weight:700;letter-spacing:-1.5px;line-height:1.06;margin-bottom:18px;color:var(--text);}
        .hero-title em{font-style:normal;color:var(--accent);}
        .hero-sub{font-size:16px;color:var(--text2);line-height:1.65;margin-bottom:32px;font-weight:400;}
        .hero-actions{display:flex;gap:12px;flex-wrap:wrap;}
        .btn-primary{background:var(--accent);color:#fff;padding:13px 28px;border-radius:12px;font-size:15px;font-weight:600;text-decoration:none;transition:all .2s;}
        .btn-primary:hover{background:var(--accent-h);}
        .btn-outline{background:transparent;color:var(--text);padding:13px 28px;border-radius:12px;font-size:15px;font-weight:500;text-decoration:none;border:1.5px solid var(--border);transition:all .2s;}
        .btn-outline:hover{border-color:var(--text);background:var(--bg);}
        .hero-img{border-radius:24px;overflow:hidden;height:360px;}
        .hero-img img{width:100%;height:100%;object-fit:cover;}

        /* AI STRIP */
        .ai-strip{background:var(--accent);padding:20px 24px;}
        .ai-strip-inner{max-width:1240px;margin:0 auto;display:flex;align-items:center;justify-content:space-between;gap:20px;flex-wrap:wrap;}
        .ai-strip-text{color:#fff;}
        .ai-strip-title{font-size:17px;font-weight:700;margin-bottom:3px;}
        .ai-strip-sub{font-size:13px;opacity:.75;}
        .ai-strip-btn{background:#fff;color:var(--accent);padding:10px 22px;border-radius:10px;font-size:14px;font-weight:700;text-decoration:none;white-space:nowrap;transition:opacity .2s;flex-shrink:0;}
        .ai-strip-btn:hover{opacity:.9;}

        /* CATALOG */
        .catalog{max-width:1240px;margin:0 auto;padding:48px 24px;}
        .catalog-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
        .catalog-title{font-size:22px;font-weight:700;letter-spacing:-0.5px;}
        .tabs{display:flex;gap:6px;flex-wrap:wrap;}
        .tab{padding:7px 18px;border-radius:100px;font-size:13px;font-weight:500;cursor:pointer;border:1.5px solid var(--border);background:var(--white);color:var(--text2);transition:all .15s;font-family:'Inter',sans-serif;}
        .tab.active{background:var(--text);color:#fff;border-color:var(--text);}
        .tab:hover:not(.active){background:var(--bg);border-color:#ccc;}

        /* GRID */
        .grid{display:grid;grid-template-columns:repeat(4,1fr);gap:20px;}
        .card{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:all .2s;cursor:pointer;display:flex;flex-direction:column;}
        .card:hover{transform:translateY(-4px);box-shadow:0 12px 40px rgba(0,0,0,.08);border-color:transparent;}
        .card-img{height:200px;overflow:hidden;background:var(--bg);position:relative;}
        .card-img img{width:100%;height:100%;object-fit:cover;transition:transform .4s;}
        .card:hover .card-img img{transform:scale(1.04);}
        .badge{position:absolute;top:12px;left:12px;font-size:11px;font-weight:700;padding:3px 9px;border-radius:6px;}
        .badge-new{background:#D1FAE5;color:#065F46;}
        .badge-hot{background:#FEF3C7;color:#92400E;}
        .badge-sale{background:#FEE2E2;color:#991B1B;}
        .card-body{padding:16px;flex:1;display:flex;flex-direction:column;}
        .card-brand{font-size:11px;font-weight:600;letter-spacing:1px;text-transform:uppercase;color:var(--text3);margin-bottom:4px;}
        .card-name{font-size:14px;font-weight:600;color:var(--text);margin-bottom:6px;line-height:1.35;}
        .card-spec{font-size:12px;color:var(--text2);line-height:1.55;flex:1;margin-bottom:14px;}
        .card-footer{display:flex;align-items:center;justify-content:space-between;margin-top:auto;}
        .card-price{font-size:18px;font-weight:700;color:var(--text);}
        .card-price-old{font-size:12px;color:var(--text3);text-decoration:line-through;margin-bottom:1px;}
        .btn-add{width:36px;height:36px;border-radius:10px;background:var(--accent);color:#fff;border:none;cursor:pointer;font-size:20px;display:flex;align-items:center;justify-content:center;transition:all .2s;line-height:1;flex-shrink:0;}
        .btn-add:hover{background:var(--accent-h);transform:scale(1.08);}

        /* AI CTA */
        .ai-cta{background:var(--white);border:1px solid var(--border);border-radius:var(--radius);padding:48px;margin:0 24px 48px;max-width:1240px;margin-left:auto;margin-right:auto;display:grid;grid-template-columns:1fr auto;align-items:center;gap:40px;}
        .ai-cta-title{font-size:28px;font-weight:700;letter-spacing:-0.8px;margin-bottom:10px;}
        .ai-cta-title em{font-style:normal;color:var(--accent);}
        .ai-cta-sub{font-size:15px;color:var(--text2);line-height:1.6;margin-bottom:24px;}
        .ai-cta-btn{background:var(--accent);color:#fff;padding:14px 32px;border-radius:12px;font-size:16px;font-weight:700;text-decoration:none;white-space:nowrap;transition:all .2s;display:inline-block;}
        .ai-cta-btn:hover{background:var(--accent-h);}
        .ai-cta-emoji{font-size:100px;line-height:1;opacity:.15;}

        footer{border-top:1px solid var(--border);background:var(--white);padding:28px 24px;text-align:center;font-size:13px;color:var(--text3);}
        footer strong{color:var(--text);}

        .fade-up{opacity:0;transform:translateY(18px);transition:opacity .5s,transform .5s;}
        .fade-up.visible{opacity:1;transform:none;}

        @media(max-width:1024px){.grid{grid-template-columns:repeat(3,1fr);}}
        @media(max-width:768px){
            .hero-inner{grid-template-columns:1fr;}
            .hero-img{display:none;}
            .grid{grid-template-columns:repeat(2,1fr);}
            .ai-cta{grid-template-columns:1fr;}
            .ai-cta-emoji{display:none;}
            .nav-search{display:none;}
        }
        @media(max-width:480px){.grid{grid-template-columns:1fr;}}
    </style>
</head>
<body>

<!-- NAV -->
<nav>
    <div class="nav-inner">
        <a class="logo" href="shop.php">Tech<span>Shop</span></a>
        <div class="nav-search"><input type="text" placeholder="Пошук товарів..."/></div>
        <a href="index.php" class="nav-ai-btn">AI-консультант</a>
    </div>
</nav>

<!-- HERO -->
<section class="hero">
    <div class="hero-inner">
        <div>
            <h1 class="hero-title">Найкраща<br/><em>електроніка</em><br/>в одному місці</h1>
            <p class="hero-sub">Не знаєш що обрати? Запитай нашого AI-консультанта.</p>
            <div class="hero-actions">
                <a href="#catalog" class="btn-primary">Переглянути каталог</a>
                <a href="index.php" class="btn-outline">AI-консультант допоможе обрати</a>
            </div>
        </div>
        <div class="hero-img">
            <img src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?w=800&q=80" alt="Електроніка"/>
        </div>
    </div>
</section>


<!-- CATALOG -->
<div class="catalog" id="catalog">
    <div class="catalog-header">
        <div class="catalog-title">Каталог товарів</div>
        <div class="tabs">
            <button class="tab active" onclick="filter(this,'all')">Всі</button>
            <button class="tab" onclick="filter(this,'laptop')">Ноутбуки</button>
            <button class="tab" onclick="filter(this,'phone')">Смартфони</button>
            <button class="tab" onclick="filter(this,'audio')">Аудіо</button>
        </div>
    </div>

    <div class="grid" id="grid">

        <!-- НОУТБУКИ -->
        <div class="card fade-up" data-cat="laptop">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=600&q=80" alt="MacBook Air M3"/>
                <span class="badge badge-sale">−14%</span>
            </div>
            <div class="card-body">
                <div class="card-brand">Apple</div>
                <div class="card-name">MacBook Air 13" M3</div>
                <div class="card-spec">8-ядерний CPU/GPU · 8 ГБ RAM · 256 ГБ SSD · до 18 год</div>
                <div class="card-footer">
                    <div>
                        <div class="card-price-old">49 999 грн</div>
                        <div class="card-price">42 990 грн</div>
                    </div>
                    <button class="btn-add" title="В кошик">+</button>
                </div>
            </div>
        </div>

        <div class="card fade-up" data-cat="laptop" style="transition-delay:.06s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1593642632559-0c6d3fc62b89?w=600&q=80" alt="ASUS VivoBook"/>
                <span class="badge badge-new">Новинка</span>
            </div>
            <div class="card-body">
                <div class="card-brand">ASUS</div>
                <div class="card-name">VivoBook 15 F1504</div>
                <div class="card-spec">Core i5-1235U · 16 ГБ RAM · 512 ГБ SSD · FHD IPS</div>
                <div class="card-footer">
                    <div><div class="card-price">18 499 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <div class="card fade-up" data-cat="laptop" style="transition-delay:.12s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600&q=80" alt="Lenovo IdeaPad"/>
            </div>
            <div class="card-body">
                <div class="card-brand">Lenovo</div>
                <div class="card-name">IdeaPad 3 15ALC6</div>
                <div class="card-spec">Ryzen 5 5500U · 8 ГБ RAM · 256 ГБ SSD · бюджетний вибір</div>
                <div class="card-footer">
                    <div><div class="card-price">14 990 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <!-- СМАРТФОНИ -->
        <div class="card fade-up" data-cat="phone" style="transition-delay:.06s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1695048133142-1a20484d2569?w=600&q=80" alt="iPhone 16 Pro"/>
                <span class="badge badge-new">Новинка</span>
            </div>
            <div class="card-body">
                <div class="card-brand">Apple</div>
                <div class="card-name">iPhone 16 Pro 256 ГБ</div>
                <div class="card-spec">A18 Pro · камера 48 МП · titanium · Dynamic Island</div>
                <div class="card-footer">
                    <div><div class="card-price">47 999 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <div class="card fade-up" data-cat="phone" style="transition-delay:.12s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=600&q=80" alt="Samsung Galaxy S25"/>
                <span class="badge badge-hot">Хіт продажів</span>
            </div>
            <div class="card-body">
                <div class="card-brand">Samsung</div>
                <div class="card-name">Galaxy S25 256 ГБ</div>
                <div class="card-spec">Snapdragon 8 Elite · 12 ГБ · камера 200 МП · Galaxy AI</div>
                <div class="card-footer">
                    <div><div class="card-price">34 999 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <div class="card fade-up" data-cat="phone" style="transition-delay:.18s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1574944985070-8f3ebc6b79d2?w=600&q=80" alt="Xiaomi Redmi Note 14 Pro"/>
            </div>
            <div class="card-body">
                <div class="card-brand">Xiaomi</div>
                <div class="card-name">Redmi Note 14 Pro</div>
                <div class="card-spec">Snapdragon 7s Gen 3 · 8 ГБ · AMOLED 120 Гц · 256 ГБ</div>
                <div class="card-footer">
                    <div><div class="card-price">11 499 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <!-- АУДІО -->
        <div class="card fade-up" data-cat="audio">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?w=600&q=80" alt="Sony WH-1000XM5"/>
                <span class="badge badge-hot">Хіт</span>
            </div>
            <div class="card-body">
                <div class="card-brand">Sony</div>
                <div class="card-name">WH-1000XM5</div>
                <div class="card-spec">Бездротові · ANC · 30 год · Bluetooth 5.2</div>
                <div class="card-footer">
                    <div><div class="card-price">9 999 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

        <div class="card fade-up" data-cat="audio" style="transition-delay:.06s">
            <div class="card-img">
                <img src="https://images.unsplash.com/photo-1588423771073-b8903fead714?w=600&q=80" alt="AirPods Pro 2"/>
            </div>
            <div class="card-body">
                <div class="card-brand">Apple</div>
                <div class="card-name">AirPods Pro 2</div>
                <div class="card-spec">ANC · Adaptive Audio · MagSafe · до 30 год з кейсом</div>
                <div class="card-footer">
                    <div><div class="card-price">8 499 грн</div></div>
                    <button class="btn-add">+</button>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    function filter(el, cat) {
        document.querySelectorAll('.tab').forEach(t => t.classList.remove('active'));
        el.classList.add('active');
        document.querySelectorAll('.card').forEach(c => {
            c.style.display = (cat === 'all' || c.dataset.cat === cat) ? '' : 'none';
        });
    }
    const obs = new IntersectionObserver(es => {
        es.forEach(e => { if (e.isIntersecting) e.target.classList.add('visible'); });
    }, { threshold: 0.08 });
    document.querySelectorAll('.fade-up').forEach(el => obs.observe(el));
</script>
</body>
</html>