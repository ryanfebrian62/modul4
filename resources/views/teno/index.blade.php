  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav id="home" class="border-gray-200 bg-gradient-to-r from-teal-800 to-emerald-600 sticky top-0 z-10">
        <div class="flex flex-wrap items-center justify-between mx-auto p-4">
            <a href="#" class="flex items-center space-x-3 rtl:space-x-reverse">
            <img src="asset/logo_teno_mantap_anjay_gurinjay-removebg-preview.png" class="size-2/12" alt="logo"/>
        <div class="w-full md:w-auto" id="navbar-default">
            <ul class="flex flex-col md:flex-row p-4 md:p-0 mt-4 md:mt-0 md:space-x-8 rtl:space-x-reverse  ">
                <li><a href="index.php" class="block py-2 px-3 text-white hover:text-yellow-400 font-semibold">Home</a></li>
                <li><a href="aboutus.php" class="block py-2 px-3 text-white hover:text-yellow-400 font-semibold">About Us</a></li>
                <li><a href="signup.php" class="block py-2 px-3 text-white hover:text-yellow-400 font-semibold">Sign Up</a></li>
                <li><a href="login.php" class="block py-2 px-3 text-white hover:text-yellow-400 font-semibold">Login</a></li>
            </ul>
        </div>
        </div>
    </nav>

    <section class="relative h-screen bg-cover bg-center" style="background-image: url('asset/bg.jpg'); background-size: cover; height: 35rem; box-shadow: 0 10px 6px -6px #727a79;">
        <!-- Overlay -->
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <!-- Content -->
        <div class="relative container mx-auto h-full flex flex-col justify-center items-start px-20 text-white">
            <h1 class="text-5xl font-bold mb-4">Temukan Tempat </h1>
            <p class="text-xl mb-6">Cari tempat favoritmu hanya di TENO</p>
            <a href="#menu" class="bg-white text-black font-semibold px-6 py-3 rounded hover:bg-gray-200">
            Mulai Mencari
            </a>
        </div>
    </section>

    <section id="menu" class="bg-white">
        <div class="max-w-7xl mx-auto px-4 py-12">
            <div class="text-center ">
                <h1 class="text-3xl font-bold">
                    Cari Tempat Ngopi dan Wisata Favoritmu dengan <span class="italic">TENO</span>
                </h1>
                <p class="text-lg text-gray-700 mt-4">Cari tempat ngopi dan wisata dengan TENO, dengan tempat-tempat yang sudah pasti bagus dan nyaman. Kami memberikan anda rekomendasi tempat yang berada di daerah <span class="font-semibold">Bogor</span>. Dengan memakai TENO, anda tidak akan kesulitan lagi jika ingin mencari tempat ngopi dan wisata yang bagus.
                </p>
            </div>
        <div class="mt-10 flex flex-col md:flex-row justify-center gap-8">
            <div class="text-center rounded-lg shadow-md p-6 w-64 bg-teal-800">
                <div class="flex justify-center items-center w-16 h-16 mx-auto mb-4 bg-teal-800">
                    <svg class="h-20 w-20 text-white" viewBox="0 0 24 24"  width="24"  height="24"  xmlns="http://www.w3.org/2000/svg"  fill="none"  stroke="currentColor"  stroke-width="2"  stroke-linecap="round"  stroke-linejoin="round"><path d="M18 8h1a4 4 0 0 1 0 8h-1" /><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z" /><line x1="6" y1="1" x2="6" y2="4" />  <line x1="10" y1="1" x2="10" y2="4" /><line x1="14" y1="1" x2="14" y2="4" /></svg>
                </div>
                <h2 class="text-white text-xl font-bold">Coffee Shop</h2>
                <a href="coffee.php" class="mt-4 inline-block px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-700">Temukan Tempat</a>
            </div>
        </div>
    </section>

    <section class="bg-gray-100 py-16">
        <div class="max-w-screen-xl mx-auto px-4 py-8">
            <!-- Judul -->
            <h1 class="text-4xl font-bold md:text-3xl text-gray-800 mb-6 text-left mt-10">
            Kafe dengan Rating Tertinggi
            </h1>
            <!-- Kartu-kartu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Kartu 1 -->
                <div class="relative rounded-lg overflow-hidden shadow-lg group">
                    <a href="etal.html">
                    <img src="asset/etal3.jpg" alt="Liburan Murah" class="w-full h-64 object-cover transform transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white text-xl font-semibold">et al Coffee & Space</div>
                    </a>
                </div>
                <!-- Kartu 2 -->
                <div class="relative rounded-lg overflow-hidden shadow-lg group">
                    <a href="uddjaya.html">
                    <img src="asset/uddjaya4.jpg" alt="Liburan Murah" class="w-full h-64 object-cover transform transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white text-xl font-semibold">UD. Djaya Coffee</div>
                    </a>
                </div>
                <!-- Kartu 3 -->
                <div class="relative rounded-lg overflow-hidden shadow-lg group">
                    <a href="esposa.html">
                    <img src="asset/esposa1.jpg" alt="Liburan Murah" class="w-full h-64 object-cover transform transition-transform duration-500 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-transparent"></div>
                    <div class="absolute bottom-4 left-4 text-white text-xl font-semibold">Esposa Coffee Forest</div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    
    <footer class="bg-gray-800 text-white">
        <div class="max-w-6xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
                <!-- Logo and Name -->
                <div class="flex justify-start">
                <a href="#home">
                    <img src="asset/logo_teno_mantap_anjay_gurinjay-removebg-preview.png" alt="Dietin Logo" class="h-16">
                </a>
                </div>
        
                <!-- Address and Contact Section -->
                <div>
                <h2 class="text-lg font-semibold mb-2">Alamat</h2>
                <p class="text-sm">
                    Jl. Telekomunikasi, Terusan Buah Batu<br />
                    Bandung, 40257, Jawa Barat, Indonesia
                </p>
                <div class="mt-4">
                    <h2 class="text-lg font-semibold mb-2">Kontak</h2>
                    <p class="text-sm flex items-center justify-center md:justify-start">
                    <i class="fas fa-phone-alt mr-2"></i> +62 895 759009
                    </p>
                    <p class="text-sm flex items-center justify-center md:justify-start mt-2">
                    <i class="fas fa-envelope mr-2"></i> info@teno.com
                    </p>
                </div>
                </div>
        
                <!-- Social Media Section -->
                <div>
                <h2 class="text-lg font-semibold mb-2">Ikuti Kami</h2>
                <div class="flex justify-center md:justify-start space-x-4 text-2xl">
                    <a href="#" class="hover:text-yellow-400"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="hover:text-yellow-400"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-yellow-400"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="hover:text-yellow-400"><i class="fab fa-youtube"></i></a>
                </div>
                </div>
            </div>
        </div>
        
        <!-- Footer Bottom -->
        <div class="bg-gradient-to-r from-teal-800 to-emerald-600 text-center py-4 mt-8">
            <p class="text-white text-sm font-medium">&copy; 2024 Teno. All Rights Reserved</p>
        </div>
    </footer>

</body>
</html>