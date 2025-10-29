
<!doctype html>
<html lang="en">
  <head>
    <style>
    nav td, td a {
      color: white;
      text-decoration: none;
    }
    nav {
        background-color: green;
        width: 100%;
    }
    .my-container{
        margin: 20px;
        width: 80%;
        margin :50px auto;
    }


    </style>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
      <nav class="navbar" style="background-color: green;">
    <table>
      <tr>
        <td style="padding: 5px"><b>Manajemen Film</b></td>
        <td style="padding: 5px"><a href="index.php">Home</a></td>
        <td style="padding: 5px"><a href="tambah.php">Tambah film</a></td>
      </tr>
    </table>
  </nav>
<div class="my-container">
  <div class="row">
    <div class="col">
        <table class="table table-bordered">
            <h2>
                Selamat Datang di Manajemen Film
            </h2>
            <p>
                ini adalah daftar film anda.
            </p>
            <thead>
                <tr class="table-success">
                    <th>No</th>
                    <th>Judul Film</th>
                    <th>Genre</th>
                    <th>Tahun rilis</th>
                    <th>Sutradara</th>
                    <th>Action</th>

                </tr>
            </thead>
            <tbody>
                <tr>
                    <?php
                        include "connection.php";
                        $no = 1;
                        $query = mysqli_query($koneksi, "SELECT * FROM film");

                        while($data = mysqli_fetch_assoc($query)) {
                            echo '
                                <tr>
                                    <td>'.$no.'</td>
                                    <td>'.$data['judul'].'</td>
                                    <td>'.$data['genre'].'</td>
                                    <td>'.$data['sutradara'].'</td>
                                    <td>'.$data['tahun'].'</td>
                                    <td>
                                        <a href="edit.php?id='.$data['id'].'" class="btn btn-primary btn-sm">Edit</a>
                                        <a href="delete.php?id='.$data['id'].'" class="btn btn-danger btn-sm"
                                        onclick="return confirm(\'Apakah kamu yakin ingin menghapus film ini?\')">
                                        Hapus
                                        </a>
                                    </td>
                                </tr>';
                            $no++;

                        }
                    ?>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="col">
        <center>
            <img src="IMG_7250.jpeg" alt="foto" width="50%">
        </center>
    </div>
  </div>


    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>