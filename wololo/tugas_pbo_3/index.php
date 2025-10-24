<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>form biotada</title>
  <style>
    body {
      font-family: ms gothic, sans-serif;
      background-image: url('xpweb.png');
      background-size: cover;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: flex-start;
      gap: 30px;
      padding: 40px;
    }

    .container {
      background: #ffffffff;
      border-radius: 10px;
      padding: 20px 30px;
      width: 300px;
      border: 5px solid #245DDA;
    }

    h2 {
      text-align: center;
      color: #000000ff;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
    }

    input, select, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border-radius: 5px;
      border: 1px solid #ccc;
    }

    input[type="radio"] {
      width: auto;
      margin-right: 5px;
    }

    .btn {
      margin-top: 15px;
      width: 100%;
      padding: 10px;
      border: none;
      color: #245DDA ;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
    }

    .btn:hover {
      background-color: #aa0da2ff;
    }

    .hasil {
      background: #e0f2fe;
      border: 1px solid #93c5fd;
      border-radius: 10px;
      padding: 15px;
      margin-top: 10px;
    }

    .hasil h3 {
      text-align: center;
      color: #0369a1;
    }
  </style>
</head>
<body>

  <!-- FORM INPUT BIODATA -->
  <div class="container">
    <h2>FORM INPUT BIODATA</h2>
    <form method="POST">
      <label>Nama Lengkap:</label>
      <input type="text" name="nama_lengkap" required>

      <label>NIS:</label>
      <input type="number" name="nis" required>

      <label>Jenis Kelamin:</label>
      <input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki
      <input type="radio" name="jenis_kelamin" value="Perempuan" required> Perempuan

      <label>Alamat:</label>
      <textarea name="alamat" rows="3" required></textarea>

      <label>Jurusan:</label>
      <select name="Jurusan" required>
        <option value="">-- Jurusan --</option>
        <option value="RPL">RPL</option>
        <option value="TKJ">TKJ</option>
        <option value="DKV">DKV</option>
        <option value="LPB">LPB</option>
        <option value="TOI">TOI</option>
      </select>

      <button type="submit" name="btn_submit" class="btn">Kirim Biodata</button>
    </form>
  </div>

  <!-- AREA TAMPILAN DATA -->
  <div class="container">
    <h2>HASIL BIOTADA ANDA</h2>

    <?php
    if (isset($_POST['btn_submit'])) {
      $nama   = $_POST['nama_lengkap'];
      $nis    = $_POST['nis'];
      $jk     = $_POST['jenis_kelamin'];
      $alamat = $_POST['alamat'];
      $Jurusan  = $_POST['Jurusan'];

      echo "<div class='hasil'>";
      echo "<h3>DATA DIRI</h3>";
      echo "<p><strong>Nama Lengkap:</strong> $nama</p>";
      echo "<p><strong>NIS:</strong> $nis</p>";
      echo "<p><strong>Jenis Kelamin:</strong> $jk</p>";
      echo "<p><strong>Alamat:</strong> $alamat</p>";
      echo "<p><strong>Jurusan:</strong> $Jurusan</p>";
      echo "</div>";
    }
    ?>
  </div>

  <div>
    <img src="it's me! valk from PHIGHTING!.png" length= "350px" width="350px">
    <audio src=""></audio>
  </div>
</body>
</html>
