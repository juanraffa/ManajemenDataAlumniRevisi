    <?php
    session_start();
    include 'koneksi.php';

    if (!isset($_SESSION['login'])) {
        header("Location: login.php");
        exit;
    }

    if ($_SESSION['role'] != 'admin') {
        header("Location: dashboard_user.php");
        exit;
    }

    // LOGIKA SEARCH
    $keyword = '';
    if (isset($_GET['search'])) {
        $keyword = mysqli_real_escape_string($koneksi, $_GET['keyword']);
        $query = "SELECT * FROM alumni 
                WHERE nama LIKE '%$keyword%' 
                OR jurusan LIKE '%$keyword%' 
                OR angkatan LIKE '%$keyword%'";
    } else {
        $query = "SELECT * FROM alumni";
    }

    $data = mysqli_query($koneksi, $query);
    $total = mysqli_num_rows($data);
    ?>

    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard Admin</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 text-gray-800">

        <div class="bg-red-800 text-white p-4 flex justify-between items-center shadow-sm">
            <div class="font-bold tracking-widest uppercase text-sm">Dashboard Admin Alumni</div>
            <a href="logout.php" class="text-xs font-bold uppercase border border-white px-3 py-1 hover:bg-white hover:text-red-800 transition">Logout</a>
        </div>

        <div class="flex min-h-screen">
            
            <div class="w-48 bg-white border-r border-gray-300 p-5 hidden md:block">
                <ul class="space-y-3 text-sm">
                    <li><a href="dashboard_admin.php" class="block font-bold text-red-800 border-l-2 border-red-800 pl-2">Data Alumni</a></li>
                </ul>
                
                <div class="mt-10">
                    <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Ringkasan</div>
                    <div class="text-xs text-gray-500">Total Alumni:</div>
                    <div class="text-xl font-black text-slate-700"><?= $total ?></div>
                </div>
            </div>

            <div class="flex-1 p-6 md:p-8">
                
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                    <h1 class="text-xl font-bold text-gray-900 italic">Daftar Data Alumni</h1>
                    
                    <div class="flex gap-2 w-full sm:w-auto">
                        <a href="dashboard_admin.php" class="flex-1 sm:flex-none text-center bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 text-xs font-bold rounded">
                            RESET
                        </a>
                        <a href="tambah.php" class="flex-1 sm:flex-none text-center bg-red-700 hover:bg-red-800 text-white px-4 py-2 text-xs font-bold rounded shadow-sm">
                            TAMBAH DATA
                        </a>
                    </div>
                </div>

                <div class="bg-white border border-gray-300 rounded-sm shadow-sm overflow-hidden">
                    
                    <div class="p-4 border-b border-gray-200 bg-gray-50">
                        <form method="GET" class="flex gap-2">
                            <input type="text" name="keyword" value="<?= htmlspecialchars($keyword) ?>" 
                                placeholder="Cari nama, jurusan, atau angkatan..." 
                                class="flex-1 border border-gray-300 p-2 text-sm focus:outline-none focus:border-red-800 rounded-sm">
                            <button type="submit" name="search" class="bg-slate-800 text-white px-6 py-2 text-xs font-bold hover:bg-black rounded-sm">
                                CARI
                            </button>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead class="bg-gray-100 border-b border-gray-300 text-gray-500 uppercase text-[10px] font-black tracking-wider">
                                <tr>
                                    <th class="p-4 text-center w-12">No</th>
                                    <th class="p-4">Nama Lengkap</th>
                                    <th class="p-4 text-center">Angkatan</th>
                                    <th class="p-4">Jurusan</th>
                                    <th class="p-4 text-center">Opsi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                <?php 
                                $no = 1;
                                if($total > 0):
                                    while ($d = mysqli_fetch_array($data)): 
                                ?>
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="p-4 text-center text-gray-400 font-mono"><?= $no++ ?></td>
                                    <td class="p-4 font-bold text-gray-700"><?= htmlspecialchars($d['nama']) ?></td>
                                    <td class="p-4 text-center text-gray-600"><?= htmlspecialchars($d['angkatan']) ?></td>
                                    <td class="p-4 text-gray-600"><?= htmlspecialchars($d['jurusan']) ?></td>
                                    <td class="p-4">
                                        <div class="flex justify-center gap-3 text-[10px] font-black uppercase">
                                            <a href="edit.php?id=<?= $d['id_alumni'] ?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                                            <span class="text-gray-300">|</span>
                                            <a href="delete.php?id=<?= $d['id_alumni'] ?>" onclick="return confirm('Hapus data?')" class="text-red-600 hover:text-red-800">Hapus</a>
                                        </div>
                                    </td>
                                </tr>
                                <?php endwhile; else: ?>
                                <tr>
                                    <td colspan="5" class="p-10 text-center text-gray-400 text-xs italic uppercase tracking-widest">Data Kosong</td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <p class="text-center text-xs text-gray-300 mt-6">
            © 2026 Juan Raffa Davidenco, All rights reserved
                </p>

            </div>
        </div>

    </body>
    </html>