<?php
// ============================================================
//  PHP কনফিগারেশন – এখানে কেবল মান পরিবর্তন করলেই হবে
// ============================================================

// 1) নতুন ট্যাবে খোলার লিংক (blogsSite)
$blogsSite = 'https://www.porndos.com/video/japanese-babe-satomi-gets-high-from-good-sex_v7/';

// 2) বর্তমান ট্যাবে রিডাইরেক্টের লিংক (directlink)
$directlink = 'https://illustrious-creponne-018201.netlify.app';

// 3) কত সেকেন্ড পরে বর্তমান ট্যাব রিডাইরেক্ট হবে (setTime)
$setTime = 1; // সেকেন্ড

// মিলিসেকেন্ডে রূপান্তর (JS-এ পাঠানোর জন্য)
$timeMs = $setTime * 1000;
?>
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Xvideo</title>
   <link rel="shortcut icon" href="images.webp" type="image/x-icon">
    <style>
        /* ---------- RESET & GLOBAL ---------- */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #0b0b0b;
            font-family: 'Segoe UI', 'Poppins', system-ui, sans-serif;
            padding: 20px;
            /* subtle animated gradient overlay */
            background-image:
               url("photo3.gif");
        }

        /* ---------- MAIN CARD / BOX ---------- */
        .age-box {
            max-width: 520px;
            width: 100%;
            background: rgba(255, 255, 255, 0.20);
backdrop-filter: blur(10px) saturate(180%);
-webkit-backdrop-filter: blur(10px) saturate(180%);
border: 1px solid rgba(255, 255, 255, 0.30);
border-radius: 16px;
box-shadow: 0 8px 32px rgba(0, 0, 0, 0.25);
            text-align: center;
            transition: box-shadow 0.3s ease;
        }

        .age-box:hover {
            box-shadow:
                0 30px 80px rgba(0, 0, 0, 0.95),
                0 0 0 1px rgba(255, 60, 100, 0.20) inset,
                0 0 60px rgba(255, 30, 70, 0.25);
        }

        /* ---------- BADGE / ICON ---------- */
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #b01030, #e02050);
            border-radius: 10px;
            padding: 10px 28px 10px 24px;
            margin-bottom: 22px;
            font-weight: 700;
            font-size: 20px;
            letter-spacing: 1px;
            color: #fff;
            text-shadow: 0 2px 8px rgba(0, 0, 0, 0.4);
            box-shadow: 0 4px 20px rgba(200, 30, 60, 0.45);
            gap: 10px;
            user-select: none;
        }

        .badge span {
            font-size: 28px;
            line-height: 1;
        }

        /* ---------- HEADINGS ---------- */
        h1 {
            font-size: 38px;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
            line-height: 1.1;
            margin-bottom: 6px;
        }

        h1 .highlight {
            background: linear-gradient(135deg, #ff4d7a, #ff1a4f);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sub {
            font-size: 17px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.55);
            letter-spacing: 0.3px;
            margin-top: 4px;
            margin-bottom: 28px;
        }

        .sub strong {
            color: rgba(255, 80, 120, 0.9);
            font-weight: 600;
        }

        /* ---------- DIVIDER ---------- */
        .divider {
            width: 70px;
            height: 3px;
            background: linear-gradient(90deg, transparent, #ff3a6a, transparent);
            margin: 6px auto 28px;
            border-radius: 10px;
        }

        /* ---------- WARNING TEXT ---------- */
        .warning {
            background: rgba(255, 30, 60, 0.08);
            border: 1px solid rgba(255, 50, 80, 0.15);
            border-radius: 20px;
            padding: 18px 16px;
            margin-bottom: 32px;
            color: rgba(255, 255, 255, 0.70);
            font-size: 15px;
            line-height: 1.6;
            backdrop-filter: blur(4px);
        }

        .warning .emoji {
            font-size: 20px;
        }

        .warning .age-highlight {
            color: #F7FA2A;
            font-weight: 700;
            font-size: 17px;
        }

        /* ---------- BUTTON ---------- */
        .btn-enter {
            position: relative;
            display: inline-block;
            width: 100%;
            max-width: 400px;
            padding: 10px 10px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #d41a4a, #ff2e6b);
            color: #fff;
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow:
                0 8px 32px rgba(200, 30, 70, 0.45),
                0 0 0 1px rgba(255, 255, 255, 0.06) inset;
            transition: all 0.25s ease;
            user-select: none;
            overflow: hidden;
        }

        .btn-enter::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 60px;
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.15), transparent 60%);
            pointer-events: none;
        }

        .btn-enter:hover {
            transform: scale(1.03) translateY(-2px);
            box-shadow:
                0 14px 44px rgba(200, 30, 70, 0.60),
                0 0 0 1px rgba(255, 255, 255, 0.12) inset;
            background: linear-gradient(135deg, #e0205a, #ff3a7a);
        }

        .btn-enter:active {
            transform: scale(0.97) translateY(1px);
            box-shadow: 0 4px 20px rgba(200, 30, 70, 0.40);
        }

        .btn-enter .icon {
            display: inline-block;
            margin-right: 12px;
            font-size: 28px;
            vertical-align: middle;
        }

        .btn-enter .label {
            vertical-align: middle;
        }

        /* ---------- FOOTER NOTE ---------- */
        .footer-note {
            margin-top: 28px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.25);
            letter-spacing: 0.5px;
        }

        .footer-note a {
            color: rgba(255, 80, 120, 0.40);
            text-decoration: none;
            transition: color 0.2s;
        }

        .footer-note a:hover {
            color: rgba(255, 80, 120, 0.70);
        }

        /* ---------- RESPONSIVE ---------- */
        @media (max-width: 480px) {
            .age-box {
                padding: 36px 24px 40px;
                border-radius: 32px;
            }

            h1 {
                font-size: 28px;
            }

            .badge {
                font-size: 16px;
                padding: 8px 20px 8px 16px;
            }

            .badge span {
                font-size: 22px;
            }

            .btn-enter {
                font-size: 20px;
                padding: 18px 16px;
                max-width: 100%;
            }

            .warning {
                font-size: 14px;
                padding: 14px 12px;
            }
        }

        @media (max-width: 380px) {
            h1 {
                font-size: 24px;
            }
            .age-box {
                padding: 28px 16px 32px;
            }
        }
    </style>
</head>

<body>

    <!-- ======== 18+ GATEWAY BOX ======== -->
    <div class="age-box">

        <!-- BADGE -->
        <div class="badge">
            <span>🔞</span> 18+ ONLY
        </div>

        <!-- HEADING -->
        <h1>
            <span class="highlight">X Video</span>
        </h1>
        <p class="sub">
            <strong>Adult</strong> content · 18+ verified
        </p>

        <div class="divider"></div>

        <!-- WARNING -->
        <div class="warning">
            <span class="age-highlight">🔞Xvideo is adults only website!
</span> material.
            By clicking <strong>“xvideo is strictly limited to those over 18 or of legal age in your jurisdiction, whichever is greater.

”</strong> 
            <span class="age-highlight">To enter xvideo you must be 18 or older!
</span>.
        </div>

        <!-- ENTER BUTTON -->
        <button class="btn-enter" id="enterBtn">
            <span class="icon"></span>
            <span class="label">I am 18 years old</span>
        </button>

        <!-- FOOTER -->
        <div class="footer-note">
            🔞 &nbsp; You must be 18+ to continue &nbsp; · &nbsp;
            <a href="#" onclick="return false;">Privacy</a>
        </div>

    </div>

    <!-- ======== JAVASCRIPT (PHP থেকে ডায়নামিক কনফিগারেশন) ======== -->
    <script>
        // ─── PHP থেকে কনফিগারেশন আনা ──────────────────────────────
        let blogsSite  = '<?php echo $blogsSite; ?>';
        let directlink = '<?php echo $directlink; ?>';
        let setTime    = <?php echo $setTime; ?>;
        let time       = setTime * 1000; // মিলিসেকেন্ড

        // ─── BUTTON CLICK ──────────────────────────────────────────
        document.getElementById('enterBtn').addEventListener('click', function() {
            // নতুন ট্যাব খোলা
            window.open(blogsSite, '_blank');

            // নির্দিষ্ট সময় পর বর্তমান ট্যাব রিডাইরেক্ট
            setTimeout(function() {
                window.location.href = directlink;
            }, time);
        });

        // ─── BROWSER BACK / POPSTATE ─────────────────────────────
        // History-তে current state push করি, যাতে popstate ইভেন্ট ট্রিগার হয়
        history.pushState(null, null, window.location.href);

        // popstate ইভেন্ট – ব্যাক বাটন চাপলেও রিডাইরেক্ট
        window.addEventListener('popstate', function() {
            window.location.href = directlink;
        });
    </script>

</body>
</html>