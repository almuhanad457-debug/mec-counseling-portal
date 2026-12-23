<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
$fullname = htmlspecialchars($_SESSION['fullname']);
?>
<HTML>
<head>
    <title>MEC students mental - Dashboard</title>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
        body { background-color: #161a19; color: #e2e8f0; min-height: 100vh; display: flex; flex-direction: column; }

        .navbar {
            background-color: #1c2220;
            padding: 15px 40px;
            border-bottom: 1px solid #2a3330;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .brand { display: flex; align-items: center; gap: 12px; }
        .logo-box {
            background-color: #6ab09e; color: #161a19;
            width: 36px; height: 36px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 18px;
        }
        .brand-text h3 { font-size: 15px; color: #fff; }
        .brand-text span { font-size: 11px; color: #8b9a95; }

        .nav-links { display: flex; gap: 8px; margin-top: 15px; padding: 0 40px; background: #1c2220; padding-bottom: 15px; border-bottom: 1px solid #2a3330; }
        .nav-btn {
            background: none; border: none; color: #94a3b8;
            padding: 8px 16px; border-radius: 20px; cursor: pointer; font-size: 13px; text-decoration: none;
        }
        .nav-btn:hover { color: #fff; }
        .nav-btn.active { background-color: #263833; color: #6ab09e; font-weight: bold; }
        .logout-link { margin-left: auto; color: #f87171; }

        .container { max-width: 950px; width: 100%; margin: 30px auto; padding: 0 20px; flex: 1; }
        .section { display: none; animation: fadeIn 0.4s ease-out; }
        .section.active { display: block; }

        h1 { font-size: 24px; margin-bottom: 6px; color: #fff; }
        .subtitle { font-size: 13px; color: #8b9a95; margin-bottom: 25px; }

        .grid-cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 15px; }
        .card {
            background-color: #1e2422; border: 1px solid #2c3532;
            padding: 20px; border-radius: 10px; cursor: pointer; transition: 0.2s;
        }
        .card:hover, .card.selected { border-color: #6ab09e; background-color: #222b28; }
        .counselor-row { display: flex; align-items: center; gap: 12px; }
        .avatar {
            width: 38px; height: 38px; border-radius: 8px; background-color: #2a3330;
            display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 13px; color: #cbd5e1;
        }
        .status { font-size: 11px; color: #6ab09e; margin-top: 4px; }

        .panel {
            background-color: #1e2422; border: 1px solid #2c3532;
            border-radius: 12px; padding: 30px; margin-top: 20px;
        }
        .center-box { text-align: center; padding: 30px 10px; }
        .icon-circle {
            width: 50px; height: 50px; background: #263833; color: #6ab09e;
            border-radius: 10px; display: inline-flex; align-items: center; justify-content: center;
            font-size: 22px; margin-bottom: 15px;
        }
        .action-btn {
            background-color: #6ab09e; color: #121716; border: none;
            padding: 11px 24px; border-radius: 6px; font-weight: bold; cursor: pointer; margin-top: 15px; font-size: 13px;
        }
        .action-btn:hover { background-color: #589c8a; }

        .chat-box { height: 220px; overflow-y: auto; border-bottom: 1px solid #2c3532; padding-bottom: 15px; margin-bottom: 15px; }
        .msg { background: #262e2c; padding: 12px 15px; border-radius: 8px; max-width: 75%; font-size: 13px; margin-bottom: 10px; }
        .msg.user { background: #263833; margin-left: auto; color: #a7f3d0; }
        .msg span { display: block; font-size: 10px; color: #8b9a95; margin-top: 5px; }
        .chat-input-row { display: flex; gap: 10px; }
        .chat-input-row input {
            flex: 1; background: #161a19; border: 1px solid #2c3532;
            padding: 10px 14px; border-radius: 6px; color: #fff; font-size: 13px;
        }

        .app-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 20px; }
        label { display: block; font-size: 12px; color: #cbd5e1; margin: 12px 0 6px; }
        select, input[type="date"], textarea {
            width: 100%; background: #161a19; border: 1px solid #2c3532;
            padding: 10px; border-radius: 6px; color: #fff; font-size: 13px;
        }
        .time-slots { display: flex; flex-wrap: wrap; gap: 8px; }
        .time-btn {
            background: #161a19; border: 1px solid #2c3532; color: #cbd5e1;
            padding: 7px 12px; border-radius: 6px; cursor: pointer; font-size: 12px;
        }
        .time-btn.selected { border-color: #6ab09e; background: #263833; color: #fff; }
        .type-row { display: flex; gap: 10px; }
        .type-btn {
            flex: 1; background: #161a19; border: 1px solid #2c3532; color: #cbd5e1;
            padding: 10px; border-radius: 6px; cursor: pointer; font-size: 12px; text-align: center;
        }
        .type-btn.selected { border-color: #6ab09e; background: #263833; color: #fff; }

        footer { text-align: center; padding: 20px; font-size: 11px; color: #64748b; }
    </style>
</head>
<body>

    <div class="navbar">
        <div class="brand">
            <div class="logo-box">&#9825;</div>
            <div class="brand-text">
                <h3>MEC students mental</h3>
                <span>health counseling portal</span>
            </div>
        </div>
        <div style="font-size: 13px; color: #8b9a95;">Welcome, <strong style="color:#fff;"><?php echo $fullname; ?></strong></div>
    </div>

    <div class="nav-links">
        <button class="nav-btn active" onclick="showTab('dashboard', this)">Dashboard</button>
        <button class="nav-btn" onclick="showTab('chat', this)">Chat</button>
        <button class="nav-btn" onclick="showTab('video', this)">Video</button>
        <button class="nav-btn" onclick="showTab('voice', this)">Voice</button>
        <button class="nav-btn" onclick="showTab('appointments', this)">Appointments</button>
        <a href="index.php" class="nav-btn logout-link" onclick="<?php session_destroy();?>">Log out</a>
    </div>

    <div class="container">

        <div id="dashboard" class="section active">
            <h1>Dashboard</h1>
            <p class="subtitle">How would you like to connect with our counselors today?</p>
            <div class="grid-cards">
                <div class="card" onclick="triggerNav('chat')">
                    <h3 style="color:#6ab09e; margin-bottom:8px;">Chat</h3>
                    <p style="font-size:12px; color:#8b9a95;">Send private text messages to a counselor.</p>
                </div>
                <div class="card" onclick="triggerNav('video')">
                    <h3 style="color:#6ab09e; margin-bottom:8px;">Video Call</h3>
                    <p style="font-size:12px; color:#8b9a95;">Start a face-to-face online video session.</p>
                </div>
                <div class="card" onclick="triggerNav('voice')">
                    <h3 style="color:#6ab09e; margin-bottom:8px;">Voice Call</h3>
                    <p style="font-size:12px; color:#8b9a95;">Talk directly via audio call with a specialist.</p>
                </div>
                <div class="card" onclick="triggerNav('appointments')">
                    <h3 style="color:#6ab09e; margin-bottom:8px;">Appointments</h3>
                    <p style="font-size:12px; color:#8b9a95;">Book an in-person or online scheduled visit.</p>
                </div>
            </div>
        </div>

        <div id="chat" class="section">
            <h1>Chat</h1>
            <p class="subtitle">Choose who you'd like to talk to.</p>
            <div class="grid-cards">
                <div class="card selected">
                    <div class="counselor-row">
                        <div class="avatar">--</div>
                        <div><strong>Available Counselor</strong><div class="status">&#9679; Ready</div></div>
                    </div>
                </div>
            </div>

            <div class="panel">
                <div class="counselor-row" style="margin-bottom: 15px; border-bottom: 1px solid #2c3532; padding-bottom: 12px;">
                    <div class="avatar">--</div>
                    <div>
                        <strong>Counselor Name</strong>
                        <div class="status">Online</div>
                    </div>
                </div>
                <div class="chat-box" id="chat-messages">
                    <div class="msg">Hello! Welcome to MEC Counseling. How can we support you today?<span>--:--</span></div>
                </div>
                <div class="chat-input-row">
                    <input type="text" id="msg-input" placeholder="Type a message...">
                    <button class="action-btn" style="margin-top:0;" onclick="sendMessage()">Send</button>
                </div>
            </div>
        </div>

        <div id="video" class="section">
            <h1>Video call</h1>
            <p class="subtitle">Choose a counselor, then start your call.</p>
            <div class="grid-cards">
                <div class="card selected">
                    <div class="counselor-row">
                        <div class="avatar">--</div>
                        <div><strong>Available Counselor</strong><div class="status">&#9679; Ready</div></div>
                    </div>
                </div>
            </div>
            <div class="panel center-box">
                <div class="icon-circle">&#128249;</div>
                <h3>Counselor Video Room</h3>
                <p style="font-size:12px; color:#8b9a95; margin-top:4px;">Waiting for assignment</p>
                <button class="action-btn" onclick="alert('Video session will start once counselors are assigned.')">Start video call</button>
            </div>
        </div>

        <div id="voice" class="section">
            <h1>Voice call</h1>
            <p class="subtitle">Choose a counselor, then start your call.</p>
            <div class="grid-cards">
                <div class="card selected">
                    <div class="counselor-row">
                        <div class="avatar">--</div>
                        <div><strong>Available Counselor</strong><div class="status">&#9679; Ready</div></div>
                    </div>
                </div>
            </div>
            <div class="panel center-box">
                <div class="icon-circle">&#128222;</div>
                <h3>Counselor Voice Line</h3>
                <p style="font-size:12px; color:#8b9a95; margin-top:4px;">Waiting for assignment</p>
                <button class="action-btn" onclick="alert('Voice session will start once counselors are assigned.')">Start voice call</button>
            </div>
        </div>

        <div id="appointments" class="section">
            <h1>Appointments</h1>
            <p class="subtitle">Visit the counseling office or meet online.</p>
            <div class="app-grid">
                <div class="panel" style="margin-top:0;">
                    <label>Counselor</label>
                    <select id="app-counselor">
                        <option>MEC Counseling Office - health counseling portal</option>
                    </select>

                    <label>Date</label>
                    <input type="date" id="app-date">

                    <label>Time</label>
                    <div class="time-slots">
                        <button type="button" class="time-btn selected" onclick="selectTime(this)">09:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">10:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">11:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">12:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">13:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">14:00</button>
                        <button type="button" class="time-btn" onclick="selectTime(this)">15:00</button>
                    </div>

                    <label>Session type</label>
                    <div class="type-row">
                        <div class="type-btn selected" onclick="selectType(this)">In person</div>
                        <div class="type-btn" onclick="selectType(this)">Online</div>
                    </div>

                    <label>Anything you'd like to share first? (optional)</label>
                    <textarea id="app-note" rows="3"></textarea>

                    <button class="action-btn" style="width:100%;" onclick="bookAppointment()">Book appointment</button>
                </div>

                <div class="panel" style="margin-top:0;">
                    <h3 style="margin-bottom:15px;">My appointments</h3>
                    <div id="appointments-list" style="font-size:13px; color:#8b9a95;">No appointments yet.</div>
                </div>
            </div>
        </div>

    </div>

    <footer>MEC students mental &middot; health counseling portal</footer>

    <script>
        function showTab(tabId, btn) {
            document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
            document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
            document.getElementById(tabId).classList.add('active');
            btn.classList.add('active');
        }

        function triggerNav(tabId) {
            const buttons = document.querySelectorAll('.nav-btn');
            buttons.forEach(btn => {
                if (btn.textContent.toLowerCase().includes(tabId.substring(0, 4))) {
                    showTab(tabId, btn);
                }
            });
        }

        function sendMessage() {
            const input = document.getElementById('msg-input');
            if (input.value.trim() === '') return;
            const box = document.getElementById('chat-messages');
            const now = new Date();
            const time = now.getHours() + ':' + String(now.getMinutes()).padStart(2, '0');
            box.innerHTML += `<div class="msg user">${input.value}<span>${time}</span></div>`;
            input.value = '';
            box.scrollTop = box.scrollHeight;
        }

        function selectTime(btn) {
            document.querySelectorAll('.time-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
        }

        function selectType(btn) {
            document.querySelectorAll('.type-btn').forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');
        }

        function bookAppointment() {
            const counselor = document.getElementById('app-counselor').value;
            const date = document.getElementById('app-date').value;
            const time = document.querySelector('.time-btn.selected').innerText;
            const type = document.querySelector('.type-btn.selected').innerText;

            if (!date) { alert('Please select a date first.'); return; }

            const list = document.getElementById('appointments-list');
            if (list.innerText === 'No appointments yet.') list.innerHTML = '';

            list.innerHTML += `
                <div style="background:#161a19; border:1px solid #2c3532; padding:12px; border-radius:6px; margin-bottom:10px;">
                    <strong style="color:#fff;">${counselor}</strong><br>
                    <span style="color:#6ab09e;">${date} at ${time} (${type})</span>
                </div>
            `;
            alert('Appointment booked successfully!');
        }
    </script>

</body>
</HTML>