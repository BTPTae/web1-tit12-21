
@extends('layouts.app')

@section('title', 'SYSTEM | สร้างการ์ดอวยพร')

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

/* BACKGROUND */

.system-world {
    min-height: 100vh;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 70px 20px;
    overflow: hidden;
    isolation: isolate;
    background:
        radial-gradient(ellipse at 50% 50%, #10234a 0%, transparent 45%),
        radial-gradient(ellipse at 10% 10%, #20104c 0%, transparent 35%),
        linear-gradient(135deg, #02040c, #080e20, #03040c);
}

.system-world::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    background-image:
        linear-gradient(rgba(66,220,255,.09) 1px, transparent 1px),
        linear-gradient(90deg, rgba(66,220,255,.09) 1px, transparent 1px);
    background-size: 45px 45px;
    animation: gridMove 15s linear infinite;
    mask-image: linear-gradient(transparent, black 30%, black 70%, transparent);
}

@keyframes gridMove {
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

/* ENERGY */

.energy {
    position: absolute;
    width: 600px;
    height: 600px;
    border-radius: 50%;
    filter: blur(100px);
    opacity: .18;
    pointer-events: none;
    animation: energyPulse 5s ease-in-out infinite alternate;
}

.energy-blue {
    background: #007bff;
    top: -280px;
    left: -200px;
}

.energy-purple {
    background: #762bff;
    right: -280px;
    bottom: -280px;
    animation-delay: 2s;
}

@keyframes energyPulse {
    from { transform: scale(.8); opacity: .1; }
    to { transform: scale(1.3); opacity: .3; }
}

/* MAGIC CIRCLE */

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

@keyframes particleFloat {
    0%, 100% { transform: translateY(0) scale(.5); opacity: .2; }
    50% { transform: translateY(-55px) scale(1.5); opacity: 1; }
}

/* MAIN */

.system-container {
    position: relative;
    z-index: 6;
    width: 100%;
    max-width: 780px;
    text-align: center;
}

/* STATUS */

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
}

.status-dot {
    width: 7px;
    height: 7px;
    background: #54ffdc;
    border-radius: 50%;
    box-shadow: 0 0 12px #54ffdc;
    animation: blink 1.5s infinite;
}

@keyframes blink {
    50% { opacity: .2; }
}

/* TITLE */

.main-title {
    margin: 25px 0 5px;
    font-family: 'Orbitron', sans-serif;
    font-size: clamp(55px, 12vw, 110px);
    font-weight: 900;
    letter-spacing: 10px;
    line-height: 1.2;
    color: white;
    text-shadow:
        0 0 10px #fff,
        0 0 25px #42dcff,
        0 0 55px #168bff,
        0 0 100px #6c45ff;
    animation: titlePulse 3s ease-in-out infinite alternate;
}

@keyframes titlePulse {
    to {
        filter: brightness(1.4);
        text-shadow:
            0 0 15px #fff,
            0 0 35px #42dcff,
            0 0 75px #168bff,
            0 0 120px #6c45ff;
    }
}

.subtitle {
    color: #8299bd;
    font-size: 12px;
    letter-spacing: 4px;
}

.title-line {
    width: min(300px, 80%);
    height: 2px;
    margin: 25px auto;
    background: linear-gradient(90deg, transparent, #42dcff, transparent);
    box-shadow: 0 0 15px #42dcff;
}

/* FORM FRAME */

.form-frame {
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
}

@keyframes frameFlow {
    to { background-position: 300% 0; }
}

.form-panel {
    position: relative;
    overflow: hidden;
    padding: 45px 50px;
    text-align: left;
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

.form-panel::before {
    content: "SYSTEM";
    position: absolute;
    top: 20px;
    right: -10px;
    font-family: 'Orbitron', sans-serif;
    font-size: clamp(60px, 12vw, 120px);
    font-weight: 900;
    color: rgba(255,255,255,.025);
    pointer-events: none;
}

/* PANEL HEADER */

.panel-header {
    position: relative;
    z-index: 1;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    padding-bottom: 22px;
    border-bottom: 1px solid rgba(66,220,255,.2);
    margin-bottom: 30px;
}

.panel-title {
    color: #9af3ff;
    font-family: 'Orbitron', sans-serif;
    font-size: 13px;
    letter-spacing: 3px;
}

.panel-code {
    color: #5b769c;
    font-family: 'Orbitron', sans-serif;
    font-size: 9px;
    letter-spacing: 2px;
}

/* FORM FIELDS */

.field-group {
    position: relative;
    z-index: 1;
    margin-bottom: 25px;
}

.field-group label {
    display: block;
    color: #a8c2e5;
    font-size: 14px;
    margin-bottom: 10px;
    letter-spacing: 1px;
}

.field-group label span {
    color: #42dcff;
    font-family: 'Orbitron', sans-serif;
    font-size: 10px;
    margin-right: 8px;
}

.field-group input {
    width: 100%;
    height: 55px;
    padding: 0 18px;
    color: white;
    font-family: 'Kanit', sans-serif;
    font-size: 16px;
    outline: none;
    border: 1px solid rgba(66,220,255,.25);
    background: rgba(2,8,20,.65);
    transition: .3s ease;
}

.field-group input::placeholder {
    color: #4e6384;
}

.field-group input:focus {
    border-color: #42dcff;
    box-shadow:
        0 0 15px rgba(66,220,255,.15),
        inset 0 0 15px rgba(66,220,255,.05);
    background: rgba(12,30,55,.8);
}

/* TEXTAREA STYLE */

.field-group textarea {
    width: 100%;
    min-height: 130px;
    padding: 15px 18px;
    resize: vertical;
    color: white;
    font-family: 'Kanit', sans-serif;
    font-size: 16px;
    line-height: 1.8;
    outline: none;
    border: 1px solid rgba(66,220,255,.25);
    background: rgba(2,8,20,.65);
    transition: .3s ease;
}

.field-group textarea::placeholder {
    color: #4e6384;
}

.field-group textarea:focus {
    border-color: #42dcff;
    box-shadow:
        0 0 15px rgba(66,220,255,.15),
        inset 0 0 15px rgba(66,220,255,.05);
    background: rgba(12,30,55,.8);
}

/* SUBMIT BUTTON */

.submit-button {
    position: relative;
    width: 100%;
    min-height: 60px;
    margin-top: 10px;
    overflow: hidden;
    border: 1px solid #42dcff;
    color: #e4faff;
    background: linear-gradient(
        100deg,
        rgba(16,87,145,.6),
        rgba(78,48,151,.6)
    );
    font-family: 'Kanit', sans-serif;
    font-size: 17px;
    font-weight: 600;
    letter-spacing: 3px;
    cursor: pointer;
    transition: .35s ease;
}

.submit-button::before {
    content: "";
    position: absolute;
    top: 0;
    left: -100%;
    width: 60%;
    height: 100%;
    transform: skewX(-25deg);
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255,255,255,.35),
        transparent
    );
    transition: .6s;
}

.submit-button:hover::before {
    left: 150%;
}

.submit-button:hover {
    background: linear-gradient(100deg, #087fbd, #6234bd);
    box-shadow:
        0 0 20px rgba(66,220,255,.4),
        0 0 45px rgba(66,220,255,.15);
    transform: translateY(-3px);
}

.submit-button:active {
    transform: scale(.98);
}

.button-icon {
    margin-right: 12px;
    color: #9af3ff;
}

/* FOOTER */

.form-footer {
    text-align: center;
    margin-top: 30px;
    font-family: 'Orbitron', sans-serif;
    color: #536b91;
    font-size: 9px;
    letter-spacing: 4px;
}

/* RESPONSIVE */

@media (max-width: 600px) {
    .system-world {
        padding: 45px 14px;
    }

    .magic-circle {
        width: 350px;
        height: 350px;
    }

    .main-title {
        letter-spacing: 5px;
    }

    .form-panel {
        padding: 35px 20px;
    }

    .panel-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .form-footer {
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

<div class="system-world">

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

    <main class="system-container">

        <div class="system-status">
            <span class="status-dot"></span>
            SYSTEM ONLINE
        </div>

        <h1 class="main-title">SYSTEM</h1>

        <div class="title-line"></div>

        <p class="subtitle">
            SHADOW MONARCH · CARD CREATION
        </p>

        <div class="form-frame">

            <div class="form-panel">

                <div class="panel-header">
                    <div class="panel-title">
                        CREATE GREETING CARD
                    </div>

                    <div class="panel-code">
                        ID : 001 / NEW
                    </div>
                </div>

                <form action="{{ route('card.index') }}" method="GET">

                    <div class="field-group">
                        <label for="to">
                            <span>01 //</span>
                            ส่งถึงใคร
                        </label>

                        <input
                            type="text"
                            id="to"
                            name="to"
                            placeholder="กรอกชื่อผู้รับ..."
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="field-group">
                        <label for="from">
                            <span>02 //</span>
                            จากใคร
                        </label>

                        <input
                            type="text"
                            id="from"
                            name="from"
                            placeholder="กรอกชื่อผู้ส่ง..."
                            maxlength="100"
                            required
                        >
                    </div>

                    <div class="field-group">
                        <label for="wish">
                            <span>03 //</span>
                            คำอวยพร
                        </label>

                        <textarea
                            id="wish"
                            name="wish"
                            placeholder="เขียนข้อความอวยพรของคุณ..."
                            maxlength="1000"
                            required
                        ></textarea>
                    </div>

                    <button type="submit" class="submit-button">
                        <span class="button-icon">✦</span>
                        CREATE CARD
                        <span class="button-icon">✦</span>
                    </button>

                </form>

            </div>

        </div>

        <div class="form-footer">
            SYSTEM READY · A NEW MESSAGE AWAITS
        </div>

    </main>
</div>
@endsection
