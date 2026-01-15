<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Jadwal Lab Komputer</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #0f2027, #203a43, #2c5364);
      color: #fff;
      min-height: 100vh;
      padding: 20px;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: column;
    }

    .header {
      text-align: center;
      margin-bottom: 30px;
    }

    .header .date-time {
      font-size: 1.2rem;
      color: #a0c4ff;
      margin-top: 8px;
    }

    .lab-info {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 10px;
      margin-top: 10px;
    }

    .lab-logo {
      width: 50px;
      height: 50px;
      background: rgba(255, 255, 255, 0.1);
      border-radius: 10px;
      display: flex;
      justify-content: center;
      align-items: center;
      font-weight: bold;
    }

    .lab-name {
      font-size: 1.4rem;
      font-weight: 600;
    }

    .day-card {
      background: rgba(30, 30, 50, 0.85);
      border-radius: 16px;
      padding: 25px;
      width: 100%;
      max-width: 400px;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(255, 255, 255, 0.15);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
      animation: fadeIn 0.8s ease;
    }

    .day-title {
      font-size: 1.6rem;
      font-weight: 600;
      color: #6ab0ff;
      margin-bottom: 15px;
      border-bottom: 2px solid rgba(106, 176, 255, 0.3);
      padding-bottom: 8px;
      text-align: center;
    }

    .subject {
      display: flex;
      justify-content: space-between;
      padding: 10px 15px;
      background: rgba(255, 255, 255, 0.05);
      border-radius: 8px;
      margin-bottom: 8px;
      font-size: 0.95rem;
      transition: background 0.3s;
    }

    .subject:hover {
      background: rgba(255, 255, 255, 0.1);
    }

    .subject-time {
      color: #a0c4ff;
      font-weight: 500;
    }

    .teacher-section {
      margin-top: 30px;
      text-align: center;
    }

    .teacher-photo {
      width: 150px;
      height: 150px;
      border-radius: 12px;
      object-fit: cover;
      border: 2px solid #6ab0ff;
      margin-bottom: 10px;
    }

    .teacher-name {
      font-size: 1.2rem;
      font-weight: 600;
      color: #6ab0ff;
    }

    .teacher-subject {
      font-size: 1rem;
      color: #fff;
      opacity: 0.85;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>
  <div class="header">
    <h1>Jadwal Lab Komputer</h1>
    <div class="date-time" id="currentDateTime">Memuat...</div>
    <div class="lab-info">
      <div class="lab-logo">SK</div>
      <div class="lab-name">Lab 2</div>
    </div>
  </div>

  <div class="schedule-container">
    <!-- Jadwal tiap hari -->
    <div class="day-card" data-day="Senin">
      <h2 class="day-title">Senin</h2>
      <div class="subject"><span>BSD</span><span class="subject-time">07.15 – 10.50</span></div>
      <div class="subject"><span>English</span><span class="subject-time">10.50 – 12.15</span></div>
      <div class="subject"><span>PBT</span><span class="subject-time">07.15 – 07.55</span></div>
    </div>

    <div class="day-card" data-day="Selasa">
      <h2 class="day-title">Selasa</h2>
      <div class="subject"><span>English</span><span class="subject-time">07.15 – 10.50</span></div>
      <div class="subject"><span>Bahasa</span><span class="subject-time">10.50 – 12.15</span></div>
      <div class="subject"><span>PPS</span><span class="subject-time">07.15 – 07.55</span></div>
    </div>

    <div class="day-card" data-day="Rabu">
      <h2 class="day-title">Rabu</h2>
      <div class="subject"><span>PPB</span><span class="subject-time">07.15 – 10.50</span></div>
      <div class="subject"><span>PST</span><span class="subject-time">10.50 – 12.15</span></div>
    </div>

    <div class="day-card" data-day="Kamis">
      <h2 class="day-title">Kamis</h2>
      <div class="subject"><span>PKK</span><span class="subject-time">07.15 – 10.50</span></div>
      <div class="subject"><span>MTK</span><span class="subject-time">10.50 – 12.15</span></div>
    </div>

    <div class="day-card" data-day="Jumat">
      <h2 class="day-title">Jumat</h2>
      <div class="subject"><span>PST</span><span class="subject-time">07.15 – 10.50</span></div>
      <div class="subject"><span>PWB</span><span class="subject-time">10.50 – 12.15</span></div>
    </div>
  </div>

  <div class="teacher-section">
    <img src="dist/img/PakYusup.png" alt="Yusuf Effendy" class="teacher-photo">
    <div class="teacher-name">YUSUF EFFENDY, S.T</div>
    <div class="teacher-subject">PPB</div>
  </div>

  <script>
    // Tampilkan tanggal & jam real-time
    function updateDateTime() {
      const now = new Date();
      const options = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
      const waktu = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
      document.getElementById("currentDateTime").textContent = now.toLocaleDateString('id-ID', options) + " | " + waktu;
    }
    setInterval(updateDateTime, 1000);
    updateDateTime();

    // Deteksi hari ini & tampilkan box sesuai
    const hariSekarang = new Date().toLocaleDateString('id-ID', { weekday: 'long' });
    const semuaHari = document.querySelectorAll('.day-card');
    semuaHari.forEach(card => {
      if (card.getAttribute('data-day').toLowerCase() !== hariSekarang.toLowerCase()) {
        card.style.display = 'none';
      }
    });
  </script>
</body>
</html>
