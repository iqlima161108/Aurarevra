<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Pengaturan - Aurarevra</title>

<script src="https://cdn.tailwindcss.com"></script>

<style>

body{
    background:#040816;
    color:white;
    font-family:Poppins,sans-serif;
}

.glass{
    background:rgba(255,255,255,0.05);
    border:1px solid rgba(255,255,255,0.08);
}

input{
    background:rgba(255,255,255,0.05);
    border:none;
    outline:none;
    color:white;
}

</style>
</head>

<body class="p-8">

<div class="glass rounded-3xl p-8 max-w-3xl mx-auto">

    <h1 class="text-4xl font-bold mb-8 bg-gradient-to-r from-violet-400 to-cyan-400 text-transparent bg-clip-text">
        Pengaturan Sistem
    </h1>

    <div class="space-y-6">

        <div>
            <label class="block mb-2 text-gray-300">
                Nama Website
            </label>

            <input type="text"
            value="Aurarevra"
            class="w-full p-4 rounded-2xl">
        </div>

        <div>
            <label class="block mb-2 text-gray-300">
                Email Admin
            </label>

            <input type="email"
            value="admin@aurarevra.com"
            class="w-full p-4 rounded-2xl">
        </div>

        <button class="bg-gradient-to-r from-violet-500 to-cyan-500 px-6 py-4 rounded-2xl font-semibold">
            Simpan Pengaturan
        </button>

    </div>

</div>

</body>
</html>