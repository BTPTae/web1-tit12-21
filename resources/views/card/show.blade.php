
@extends('layouts.app')

@section('title', 'SYSTEM | การ์ดอวยพร')

@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700;800&family=Orbitron:wght@400;600;700;800;900&display=swap');

:root {
    --blue: #42dcff;
    --cyan: #9af3ff;
    --purple: #925cff;
    --dark: #030611;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    background: var(--dark);
    color: white;
    font-family: 'Kanit', sans-serif;
    overflow-x: hidden;
}

.shadow-world {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 80px 20px;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 50%, #10234a 0%, transparent 45%),
        radial-gradient(ellipse at 10% 10%, #20104c 0%, transparent 35%),
        linear-gradient(135deg, #02040c, #080e20, #03040c);
}

/* BACKGROUND GRID */

.shadow-world::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image:
        linear-gradient(rgba(66,220,255,.09) 1px, transparent 1px),
        linear-gradient(90deg, rgba(66,220,255,.09) 1px, transparent 1px);
    background-size: 45px 45px;
    mask-image: linear-gradient(transparent, black 30%, black 70%, transparent);
    animation: gridMove 15s linear infinite;
}

@keyframes gridMove {
    from { background-position: 0 0; }
    to { background-position: 45px 45px; }
}

/* SCANLINES */

.scanlines {
    position: absolute;
    inset: 0;
    z-index: 5;
    pointer-events: none;
    opacity: .12;
    background: repeating-linear-gradient(
        to bottom,
        transparent 0px,
        transparent 3px,
        rgba(110,220,255,.15) 4px
    );
}

/* ENERGY GLOW */

.energy {
    position: absolute;
    width: 650px;
    height: 650px;
    border-radius: 50%;
    filter: blur(100px);
    opacity: .18;
    pointer-events: none;
    animation: energyPulse 5s ease-in-out infinite alternate;
}

.energy-blue {
    background: #007bff;
    top: -300px;
    left: -200px;
}

.energy-purple {
    background: #762bff;
    right: -300px;
    bottom: -300px;
    animation-delay: 2s;
}

@keyframes energyPulse {
    from { transform: scale(.8); opacity: .1; }
    to { transform: scale(1.3); opacity: .3; }
}

/* ROTATING MAGIC CIRCLES */

.magic-circle {
    position: absolute;
    width: 550px;
    height: 550px;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    border: 1px solid rgba(66,220,255,.13);
    border-radius: 50%;
    box-shadow:
        0 0 35px rgba(66,220,255,.08),
        inset 0 0 35px rgba(66,220,255,.08);
    animation: rotateCircle 35s linear infinite;
    pointer-events: none;
}

.magic-circle::before,
.magic-circle::after {
    content: "";
    position: absolute;
    inset: 25px;
    border: 1px dashed rgba(146,92,255,.3);
    border-radius: 50%;
}

.magic-circle::after {
    inset: 75px;
    border-style: solid;
    border-color: rgba(66,220,255,.15);
}

@keyframes rotateCircle {
    to { transform: translate(-50%, -50%) rotate(360deg); }
}

/* PARTICLES */

.particle {
    position: absolute;
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: #9af3ff;
    box-shadow: 0 0 12px 3px rgba(66,220,255,.7);
    animation: particleFloat 7s ease-in-out infinite;
}

.p1 { top: 12%; left: 12%; }
.p2 { top: 22%; left: 85%; animation-delay: 1s; }
.p3 { top: 75%; left: 17%; animation-delay: 2s; }
.p4 { top: 65%; left: 91%; animation-delay: 3s; }
.p5 { top: 45%; left: 8%; animation-delay: 1.5s; }
.p6 { top: 85%; left: 75%; animation-delay: 2.5s; }
.p7 { top: 10%; left: 60%; animation-delay: 3.5s; }
.p8 { top: 90%; left: 40%; animation-delay: 4s; }
.p9 { top: 35%; left: 95%; animation-delay: 2s; }
.p10 { top: 55%; left: 30%; animation-delay: 1s; }

@keyframes particleFloat {
    0%, 100% { transform: translateY(0) scale(.5); opacity: .2; }
    50% { transform: translateY(-55px) scale(1.5); opacity: 1; }
}

/* LIGHTNING */

.lightning {
    position: absolute;
    width: 2px;
    height: 180px;
    background: linear-gradient(transparent, #8beaff, #fff, transparent);
    filter: drop-shadow(0 0 8px #42dcff);
    opacity: 0;
    transform: rotate(35deg);
    animation: lightningFlash 6s infinite;
}

.l1 { top: 12%; left: 25%; }
.l2 { top: 55%; right: 20%; animation-delay: 2s; }
.l3 { bottom: 5%; left: 65%; animation-delay: 4s; }

@keyframes lightningFlash {
    0%, 90%, 100% { opacity: 0; }
    91% { opacity: 1; }
    92% { opacity: .1; }
    93% { opacity: 1; }
    95% { opacity: 0; }
}

/* MAIN CONTENT */

.monarch-container {
    position: relative;
    z-index: 6;
    width: 100%;
    max-width: 950px;
    text-align: center;
}

/* SYSTEM HEADER */

.system-status {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 9px 22px;
    border: 1px solid rgba(66,220,255,.4);
    background: rgba(5,25,50,.6);
    color: #8ceaff;
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    letter-spacing: 4px;
    box-shadow: 0 0 20px rgba(66,220,255,.12);
    animation: statusGlow 3s infinite alternate;
}

.status-dot {
    width: 7px;
    height: 7px;
    background: #54ffdc;
    border-radius: 50%;
    box-shadow: 0 0 12px #54ffdc;
    animation: dotBlink 1.5s infinite;
}

@keyframes dotBlink {
    50% { opacity: .2; }
}

@keyframes statusGlow {
    to { box-shadow: 0 0 30px rgba(66,220,255,.3); }
}

/* BIG SYSTEM TITLE */

.main-title {
    position: relative;
    display: block;
    margin: 30px 0 10px;
    font-family: 'Orbitron', sans-serif;
    font-size: clamp(55px, 12vw, 125px);
    font-weight: 900;
    letter-spacing: 12px;
    line-height: 1.1;
    color: #fff;
    text-shadow:
        0 0 10px #fff,
        0 0 25px #42dcff,
        0 0 55px #168bff,
        0 0 100px #6c45ff;
    animation: titlePulse 3s ease-in-out infinite alternate;
}

@keyframes titlePulse {
    from {
        filter: brightness(.8);
        text-shadow:
            0 0 10px #fff,
            0 0 25px #42dcff,
            0 0 50px #168bff;
    }
    to {
        filter: brightness(1.4);
        text-shadow:
            0 0 15px #fff,
            0 0 35px #42dcff,
            0 0 75px #168bff,
            0 0 120px #6c45ff;
    }
}

/* LIGHT SWEEP */

.title-sweep {
    width: min(360px, 80%);
    height: 2px;
    margin: 25px auto;
    position: relative;
    overflow: hidden;
    background: rgba(66,220,255,.2);
    box-shadow: 0 0 15px #42dcff;
}

.title-sweep::after {
    content: "";
    position: absolute;
    width: 80px;
    height: 100%;
    left: -100px;
    background: white;
    box-shadow: 0 0 20px 5px #42dcff;
    animation: sweep 3s linear infinite;
}

@keyframes sweep {
    to { left: 120%; }
}

.subtitle {
    color: #8299bd;
    font-size: 12px;
    letter-spacing: 5px;
    margin-top: 15px;
}

/* DIVIDER */

.divider {
    display: flex;
    align-items: center;
    gap: 18px;
    max-width: 430px;
    margin: 35px auto;
}

.divider span {
    flex: 1;
    height: 1px;
    background: linear-gradient(90deg, transparent, #42dcff);
}

.divider span:last-child {
    background: linear-gradient(90deg, #42dcff, transparent);
}

.divider i {
    width: 10px;
    height: 10px;
    border: 1px solid #9af3ff;
    transform: rotate(45deg);
    box-shadow: 0 0 15px #42dcff;
}

/* CARD FRAME */

.card-frame {
    position: relative;
    padding: 2px;
    background: linear-gradient(
        120deg,
        #42dcff,
        #4524a5,
        #8b5cff,
        #42dcff
    );
    background-size: 300% 300%;
    animation: frameFlow 5s linear infinite;
    clip-path: polygon(
        0 35px, 35px 0,
        calc(100% - 35px) 0, 100% 35px,
        100% calc(100% - 35px),
        calc(100% - 35px) 100%,
        35px 100%, 0 calc(100% - 35px)
    );
    filter: drop-shadow(0 0 25px rgba(66,220,255,.2));
}

@keyframes frameFlow {
    to { background-position: 300% 0; }
}

/* CARD */

.greeting-card {
    position: relative;
    overflow: hidden;
    padding: 55px 55px 45px;
    background:
        radial-gradient(ellipse at 50% 0%, rgba(42,119,210,.2), transparent 60%),
        linear-gradient(145deg, #0c162d, #060a16 65%, #100e27);
    clip-path: polygon(
        0 35px, 35px 0,
        calc(100% - 35px) 0, 100% 35px,
        100% calc(100% - 35px),
        calc(100% - 35px) 100%,
        35px 100%, 0 calc(100% - 35px)
    );
}

.greeting-card::before {
    content: "SYSTEM";
    position: absolute;
    top: 15px;
    left: 50%;
    transform: translateX(-50%);
    font-family: 'Orbitron', sans-serif;
    font-size: clamp(65px, 13vw, 140px);
    font-weight: 900;
    letter-spacing: 10px;
    color: rgba(255,255,255,.025);
    pointer-events: none;
    white-space: nowrap;
}

.card-top {
    position: relative;
    z-index: 1;
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    color: #6b9acb;
    letter-spacing: 5px;
}

.recipient-label {
    margin-top: 35px;
    color: #8ca4c9;
    font-size: 13px;
    letter-spacing: 4px;
}

.recipient {
    font-size: clamp(30px, 6vw, 52px);
    font-weight: 700;
    margin: 8px 0 30px;
    color: white;
    text-shadow: 0 0 25px rgba(66,220,255,.6);
}

.message-box {
    position: relative;
    z-index: 1;
    max-width: 700px;
    margin: auto;
    padding: 30px 25px;
    background: rgba(2,8,20,.55);
    border-top: 1px solid rgba(66,220,255,.35);
    border-bottom: 1px solid rgba(66,220,255,.35);
    box-shadow: inset 0 0 30px rgba(66,220,255,.04);
}

.quote-mark {
    font-family: Georgia, serif;
    font-size: 55px;
    line-height: .6;
    color: #42dcff;
    opacity: .7;
}

.message {
    font-size: 19px;
    line-height: 2;
    font-weight: 300;
    color: #e0edff;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.sender {
    margin-top: 30px;
    color: #8298b9;
    font-size: 13px;
    letter-spacing: 3px;
}

.sender strong {
    display: block;
    margin-top: 7px;
    color: #8beaff;
    font-size: 24px;
    font-weight: 600;
    text-shadow: 0 0 15px rgba(66,220,255,.4);
}

/* FOOTER */

.card-footer {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 15px;
    margin-top: 40px;
}

.rank {
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    color: #6d85a8;
    letter-spacing: 3px;
}

.back-button {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 14px 25px;
    color: #b9f2ff;
    text-decoration: none;
    font-size: 14px;
    letter-spacing: 1px;
    border: 1px solid rgba(66,220,255,.55);
    background: rgba(20,65,100,.2);
    transition: .35s ease;
    clip-path: polygon(
        0 0, calc(100% - 12px) 0,
        100% 12px, 100% 100%,
        12px 100%, 0 calc(100% - 12px)
    );
}

.back-button:hover {
    color: white;
    background: rgba(36,142,205,.35);
    box-shadow: 0 0 30px rgba(66,220,255,.35);
    transform: translateY(-4px);
}

.back-button span {
    font-size: 21px;
}

/* SYSTEM FOOTER */

.system-footer {
    margin-top: 30px;
    font-family: 'Orbitron', sans-serif;
    font-size: 9px;
    color: #536b91;
    letter-spacing: 4px;
}

/* RESPONSIVE */

@media (max-width: 600px) {
    .shadow-world {
        padding: 50px 14px;
    }

    .magic-circle {
        width: 350px;
        height: 350px;
    }

    .main-title {
        letter-spacing: 5px;
    }

    .greeting-card {
        padding: 40px 18px 30px;
    }

    .message-box {
        padding: 25px 12px;
    }

    .message {
        font-size: 16px;
    }

    .card-footer {
        justify-content: center;
    }

    .rank {
        width: 100%;
        text-align: center;
    }

    .system-footer {
        letter-spacing: 2px;
    }
}

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
    }
}
</style>

<div class="shadow-world">

    <div class="scanlines"></div>

    <div class="energy energy-blue"></div>
    <div class="energy energy-purple"></div>

    <div class="magic-circle"></div>

    <div class="particle p1"></div>
    <div class="particle p2"></div>
    <div class="particle p3"></div>
    <div class="particle p4"></div>
    <div class="particle p5"></div>
    <div class="particle p6"></div>
    <div class="particle p7"></div>
    <div class="particle p8"></div>
    <div class="particle p9"></div>
    <div class="particle p10"></div>

    <div class="lightning l1"></div>
    <div class="lightning l2"></div>
    <div class="lightning l3"></div>

    <main class="monarch-container">

        <div class="system-status">
            <span class="status-dot"></span>
            SYSTEM ONLINE
        </div>

        <h1 class="main-title">SYSTEM</h1>

        <div class="title-sweep"></div>

        <p class="subtitle">
            SHADOW MONARCH · GREETING INTERFACE
        </p>

        <div class="divider">
            <span></span>
            <i></i>
            <span></span>
        </div>

        <div class="card-frame">
            <section class="greeting-card">

                <div class="card-top">
                    SYSTEM MESSAGE // 001
                </div>

                <div class="recipient-label">
                    A MESSAGE FOR
                </div>

                <h2 class="recipient">
                    {{ $to }}
                </h2>

                <div class="message-box">
                    <div class="quote-mark">“</div>

                    <p class="message">{{ $wish }}</p>

                    <div class="quote-mark">”</div>
                </div>

                <div class="sender">
                    MESSAGE FROM
                    <strong>{{ $from }}</strong>
                </div>

                <div class="card-footer">

                    <div class="rank">
                        SHADOW RANK : SSS
                    </div>

                    <a href="{{ route('card.index') }}" class="back-button">
                        <span>↶</span>
                        สร้างการ์ดใบใหม่
                    </a>

                </div>

            </section>
        </div>

        <div class="divider">
            <span></span>
            <i></i>
            <span></span>
        </div>

        <div class="system-footer">
            ARISE · AWAKEN · CONQUER
        </div>

    </main>
</div>
@endsection
