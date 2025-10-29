<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah film</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>

  <style>
    body {
      background-color: rgb(162, 236, 152);
    }

    td, td a {
      color: white;
      text-decoration: none;
    }

    .form-container {
      background-color: white;
      border-radius: 10px;
      padding: 20px 30px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
      width: 40%;
      margin: 40px auto;
    }

    nav {
      width: 100%;
      position: absolute;
      top: 0;
      left: 0;
    }

    .form-container b {
      font-size: 20px;
    }
  </style>

  <!-- Navbar -->
  <nav class="navbar" style="background-color: green;">
    <table>
      <tr>
        <td style="padding: 5px"><b>Manajemen Film</b></td>
        <td style="padding: 5px"><a href="index.php">Home</a></td>
        <td style="padding: 5px"><a href="tambah.php">Tambah film</a></td>
      </tr>
    </table>
  </nav>

  <!-- Form -->
  <div class="form-container">
    <div style="text-align: center">
      <b>Tambah FILM</b>
    </div>

    <form action="create.php" method="POST">
        <div class="mb-3">
            <label for="judul" class="form-label" >Judul FILM</label>
            <input type="text"  class="form-control" name="judul" placeholder="judul film">
        </div>
        <label for = "genre" class="form-label">Genre</label>
        <select class="form-select" name="genre" aria-label="Default select example">
            <option selected>Pilih genre</option>
            <option value="1">Action</option>
            <option value="2">Romance</option>
            <option value="3">Horror</option>
            <option value="4">Comedy</option>
        </select>

        <div class="mb-3">
            <label for="sutradara" class="form-label" >Sutradara</label>
            <input type="text"  class="form-control" name="sutradara" placeholder="Sutradara">
        </div>
        <div class="mb-3">
            <label for="tahun" class="form-label" >Tahun</label>
            <input type="number"  class="form-control" name="tahun" placeholder="Tahun"
                      min="1888" max="2025" step="1" require>
        </div>
        <button type="submit" style="width: 100%; background-color : green">Tambah</button>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>
l