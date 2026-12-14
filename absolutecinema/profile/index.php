<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        .biodata-cards {
            position: relative;
            display: flex;
            justify-content: center;
            gap: 180px;
            flex-wrap: wrap;
            margin-bottom: 40px;
            z-index: 1010;
        }
        .biodata-cards .card {
            background-color: #d3d3d3;
            padding: 35px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .biodata-cards .card h3 {
            margin-bottom: 10px;
            font-size: 22px;
            font-weight: bold;
            color: #222;
        }
        .biodata-cards .card p {
            margin: 5px 0;
            font-size: 16px;
            color: #333;
        }
        .biodata-cards .card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0,0,0,0.4);
            background-color: #c0c0c0;
        }
        #button{
            position: absolute;
            z-index: 11000;
            font-size: 1em;
            color: black;
            background-color: white;
            padding: 10px 50px;
            border-radius: 20px;
            text-decoration: none;
            transform: translateY(100px);
            bottom: -100px;
        }
        .crown-container {
            position: relative;
            display: inline-block;
        }
        
        .crown {
        position: absolute;
        top: -33px;
        left: 83%;
        transform: translateX(-17%) rotate(20deg);
        width: 70px;
        }
    </style>

</head>
<body>
    <div class="paralax">
        <!-- Background Images -->
        <img src="stars.png" id="stars" alt="Stars Background" />
        <img src="meteorid.png" id="meteorid" alt="Meteorid" />
        <img src="rocketttt.png" id="rocket" alt="Rocket" />

        <!-- Main Text -->
        <h1 id="text">Hello This is <br />My Profile</h1>
        <!-- Button -->
        <a href="../index.php" id="button"> <---   Byeee</a>
    </div>
    <div class="description">
        <div class="biodata-cards">
            <div class="card">
            <div class="crown-container">
                    <img src="mahkota.png" alt="Mahkota" class="crown">
                </div>
                <img src="sypp.jpeg" alt="Foto Syahrul Gunawan" class="profile-photo">
                <h3>Syahrul Gunawan</h3>
                <p>4.31.23.2.20</p>
                <p>SMKN 3 Kendal</p>
                <p>Rekayasa Perangkat Lunak</p>
            </div>
            <div class="card">
                <img src="ilmm.jpg" alt="Foto Jane Smith" class="profile-photo">
                <h3>Muhammad Ilman Khakima</h3>
                <p>4.31.23.2.13</p>
                <p>SMKN 2 Kendal</p>
                <p>Teknik Otomasi Industri</p>
            </div>
        </div>
        <button id="scrollButton" onclick="scrollToTop()" style="
            display: none; /* awalnya disembunyikan */
            position: fixed; 
            bottom: 20px; 
            left: 50%; 
            transform: translateX(-50%); 
            padding: 10px 20px; 
            border-radius: 12px;
            background-color: #38073b;
            color: white;
            font-family: 'Acme', sans-serif;
            font-size: 16px;
            border: none;
            cursor: pointer;
        ">
        Kembali ke Login
        </button>

        <script>
        function scrollToTop() {
        window.scrollTo({
            top: 515,
            behavior: 'smooth'
        });
        }

        // fungsi untuk cek scroll
        window.addEventListener('scroll', function() {
        const button = document.getElementById('scrollButton');

        // Cek apakah sudah scroll mendekati bawah
        if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 10) {
            button.style.display = 'block'; // tampilkan tombol
        } else {
            button.style.display = 'none'; // sembunyikan tombol
        }
        });
        </script>



        <p>Thank Youuu</p>
    </div>

    <script src="script.js"></script>
</body>
</html>
