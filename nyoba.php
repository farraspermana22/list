<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Petshop - Daftar Produk</title>
<style>
:root {
  --primary: #05b517;
  --primary-dark: #03960f;
  --secondary: #111;
  --bg-light: #ffffff;
  --bg-alt: #f8fdf8;
}

html, body {
  height: 100%;
  margin: 0;
  display: flex;
  flex-direction: column;
  background: var(--bg-light);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: var(--secondary);
}

header {
  background: linear-gradient(90deg, var(--primary), var(--primary-dark));
  padding: 30px;
  text-align: center;
  color: white;
  box-shadow: 0 3px 10px rgba(0,0,0,0.2);
}

header h1 {
  margin: 0;
  font-size: 32px;
}

header p {
  margin: 8px 0 0;
  font-size: 16px;
  opacity: 0.9;
}

.container {
  max-width: 1000px;
  margin: 30px auto;
  background: var(--bg-light);
  padding: 25px;
  border-radius: 14px;
  box-shadow: 0 6px 18px rgba(0,0,0,0.12);
  flex: 1;
}

/* Searchbar */
.searchbar form {
  display: flex;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
  margin-bottom: 20px;
}

.searchbar input {
  flex: 1;
  min-width: 180px;
  padding: 12px;
  border: 2px solid var(--primary);
  border-radius: 8px;
  font-size: 15px;
  transition: all 0.3s ease-in-out;
}

.searchbar input:focus {
  outline: none;
  box-shadow: 0 0 6px var(--primary);
  transform: scale(1.02);
}

.searchbar button {
  padding: 12px 16px;
  border: none;
  border-radius: 8px;
  background: var(--primary);
  color: white;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease-in-out;
}

.searchbar button:hover {
  background: var(--primary-dark);
  transform: scale(1.05);
}

/* Table */
table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
  border-radius: 10px;
  overflow: hidden;
}

th, td {
  padding: 14px;
  border-bottom: 1px solid #e6e6e6;
  text-align: left;
  transition: all 0.2s ease-in-out;
}

th {
  background: var(--primary);
  color: white;
  font-size: 15px;
}

tbody tr {
  background: white;
  transition: background 0.3s ease, transform 0.2s ease;
}

tbody tr:nth-child(even) {
  background: var(--bg-alt);
}

tbody tr:hover {
  background: #e8fbe8;
  transform: scale(1.01);
  box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.pet-icon {
  width: 22px;
  vertical-align: middle;
  margin-right: 6px;
  transition: transform 0.3s;
}

tbody tr:hover .pet-icon {
  transform: rotate(15deg) scale(1.2);
}

footer {
  background: var(--primary);
  color: white;
  text-align: center;
  padding: 18px;
  font-size: 0.95rem;
  margin-top: auto;
  border-top: 4px solid var(--primary-dark);
}

/* Responsif */
@media (max-width: 768px) {
  .searchbar form {
    flex-wrap: wrap;
  }
  .searchbar input {
    flex: 1 1 100%;
    margin-bottom: 6px;
  }
  .searchbar button {
    flex: 1 1 48%;
  }
}
</style>
</head>
<body>
<header>
  <h1>🐾 Daftar Produk Petshop</h1>
  <p>Temukan kebutuhan teman Anda dengan mudah</p>
</header>

<div class="container">
  <div class="searchbar">
    <form method="GET">
      <input type="text" name="q" placeholder="Cari ID atau Nama Produk…" 
             value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
      <button type="submit">🔍 Search</button>
      <button type="button" onclick="window.location.href='<?php echo basename(__FILE__); ?>'">↺ Reset</button>
    </form>
  </div>

  <table>
    <thead>
      <tr>
        <th>ID PRODUK</th>
        <th>NAMA PRODUK</th>
        <th>HARGA ONLINE</th>
        <th>HARGA MEMBER</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $conn = new mysqli("localhost", "root", "", "db_toko");
      if ($conn->connect_error) { die("Koneksi gagal: " . $conn->connect_error); }

      $q = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : '';
      $sql = "SELECT id_produk, nama_produk, harga_online, harga_member FROM produk";
      if ($q !== '') { $sql .= " WHERE id_produk LIKE '%$q%' OR nama_produk LIKE '%$q%'"; }

      $result = $conn->query($sql);
      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>";
          echo "<td>" . htmlspecialchars($row['id_produk']) . "</td>";
          echo "<td>" . htmlspecialchars($row['nama_produk']) . "</td>";
          echo "<td>Rp " . number_format($row['harga_online'], 0, ',', '.') . "</td>";
          echo "<td>Rp " . number_format($row['harga_member'], 0, ',', '.') . "</td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='4'>Tidak ada data ditemukan</td></tr>";
      }
      $conn->close();
      ?>
    </tbody>
  </table>
</div>

<footer>
  <p>&copy; 2025 JOUKOUI@COPYRIGHT.</p>
</footer>
</body>
</html>
