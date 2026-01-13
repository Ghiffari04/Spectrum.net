@extends('layout_wifi')

@section('content')

    <div class="flex items-center justify-center min-h-screen">
        <div class="text-center px-4">

            <div class="flex justify-center mb-8">
                <img src="{{ asset('img/NET.png') }}" alt="Spectrum.net" class="h-20 w-auto object-contain drop-shadow-lg">
            </div>

            <div class="mb-6 flex justify-center">
                <div class="rounded-full border-4 border-[#00ff41] p-4 shadow-[0_0_30px_#00ff41] bg-black/30">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-[#00ff41]" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
            </div>

            <h2 class="text-4xl font-bold text-[#00ff41] mb-2 tracking-widest drop-shadow-md">CONNECTED</h2>
            <p class="text-green-400 opacity-80 mb-8">Internet access granted successfully.</p>

            <div
                class="mb-10 bg-gray-900/80 p-6 rounded-2xl border border-gray-700/50 inline-block min-w-[320px] shadow-xl">
                <p class="text-gray-400 text-xs uppercase tracking-[0.2em] mb-3">Session Expires In</p>

                <div id="countdown" class="text-5xl font-mono font-bold text-white tracking-widest mb-4">
                    ...
                </div>

                <div class="h-1.5 w-full bg-gray-700 rounded-full overflow-hidden">
                    <div id="progressBar"
                        class="h-full bg-[#00ff41] shadow-[0_0_10px_#00ff41] transition-all duration-1000 ease-linear"
                        style="width: 100%"></div>
                </div>
            </div>

            <div>
                <a href="https://google.com"
                    class="inline-block px-10 py-4 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-full transition shadow-[0_0_20px_rgba(16,185,129,0.4)] tracking-wide hover:scale-105 transform duration-200">
                    START BROWSING
                </a>
            </div>

        </div>
    </div>

    <script>
        // Ambil sisa waktu & pastikan dibulatkan ke integer (Math.floor)
        let timeLeft = Math.floor({{ $remainingSeconds ?? 0 }});
        const totalDuration = {{ ($voucher->duration ?? 1) * 3600 }};

        function updateTimer() {
            // Bulatkan timeLeft setiap kali update biar aman
            timeLeft = Math.floor(timeLeft);

            if (timeLeft <= 0) {
                document.getElementById("countdown").innerHTML = "EXPIRED";
                document.getElementById("countdown").classList.add("text-red-500");
                window.location.reload();
                return;
            }

            let hours = Math.floor(timeLeft / 3600);
            let minutes = Math.floor((timeLeft % 3600) / 60);
            let seconds = Math.floor(timeLeft % 60); // 🔥 Kuncinya disini: Math.floor

            // Format biar ada nol di depan (01:05:09)
            let h = hours < 10 ? "0" + hours : hours;
            let m = minutes < 10 ? "0" + minutes : minutes;
            let s = seconds < 10 ? "0" + seconds : seconds;

            // Update Teks
            document.getElementById("countdown").innerHTML = h + ":" + m + ":" + s;

            // Update Progress Bar
            let percentage = (timeLeft / totalDuration) * 100;
            if (percentage > 100) percentage = 100;
            document.getElementById("progressBar").style.width = percentage + "%";

            // Ubah warna jadi merah kalau sisa kurang dari 5 menit
            if (timeLeft < 300) {
                document.getElementById("progressBar").classList.remove("bg-[#00ff41]");
                document.getElementById("progressBar").classList.add("bg-red-500");
                document.getElementById("countdown").classList.add("text-red-400");
            }

            timeLeft--;
        }

        setInterval(updateTimer, 1000);
        updateTimer(); 
    </script>

@endsection