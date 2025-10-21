<?php
session_start();
$pdo = new PDO("mysql:host=localhost;dbname=bd_don", "root", "");
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// --- Suppression si confirmée (via modal) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_delete'], $_POST['id_urgence'])) {
    $id = (int) $_POST['id_urgence'];
    $stmt = $pdo->prepare("DELETE FROM urgence WHERE id_urgence = :id");
    $stmt->execute(['id' => $id]);
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

// ID_CENTREh peut être null pour le super admin
$centre = $_SESSION['ID_CENTREh'] ?? null;

// Récupération des urgences
if ($centre) {
    $stmt = $pdo->prepare("
        SELECT e.id_urgence, e.date, u.nom_centre, g.libelle 
        FROM urgence e 
        JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
        JOIN grp_sanguin g ON e.id_grp_sanguin = g.id_grp_sanguin 
        WHERE e.id_centre = :centre
        ORDER BY e.id_urgence DESC 
        LIMIT 6
    ");
    $stmt->execute([':centre' => $centre]);
} else {
    $stmt = $pdo->query("
        SELECT e.id_urgence, e.date, u.nom_centre, g.libelle 
        FROM urgence e 
        JOIN centre_hospitaliere u ON e.id_centre = u.id_centre
        JOIN grp_sanguin g ON e.id_grp_sanguin = g.id_grp_sanguin 
        ORDER BY e.id_urgence DESC 
        LIMIT 6
    ");
}
$urgences = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Urgences</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">

    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.png">
    <link href="../../../../css?family=Roboto:300,400,500,700,900" rel="stylesheet">

    <!-- Bootstrap 4 -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">

    <link rel="stylesheet" href="assets/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="assets/css/select2.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php require 'header.php'; ?>

<div class="page-wrapper">
  <div class="content container-fluid">
    <div class="page-header">
      <div class="row">
        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
          <h5 class="text-uppercase mb-0 mt-0 page-title">Les Urgences en cours</h5>
        </div>
        <div class="col-lg-6 col-md-6 col-sm-6 col-12">
          <ul class="breadcrumb float-right p-0 mb-0">
            <li class="breadcrumb-item"><a href="Dashboard.php"><i class="fas fa-home"></i> Home</a></li>
            <li class="breadcrumb-item"><span>les_urgences</span></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col text-right">
        <a href="ajouter_urgence.php" class="btn btn-primary btn-rounded"><i class="fas fa-plus"></i> Ajouter urgence</a>
      </div>
    </div>

    <div class="row">
      <div class="col-md-12 mb-3">
        <div class="table-responsive">
          <table class="table custom-table datatable">
            <thead class="thead-light">
              <tr>
                <th>Groupe</th>
                <th>Centre</th>
                <th>Date</th>
                <th class="text-right">Action</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($urgences as $urgence): ?>
                <tr>
                  <td><?= htmlspecialchars($urgence['libelle']) ?></td>
                  <td><?= htmlspecialchars($urgence['nom_centre']) ?></td>
                  <td><?= htmlspecialchars($urgence['date']) ?></td>
                  <td class="text-right">
                    <!-- Bouton qui ouvre le modal (Bootstrap 4) -->
                    <button type="button"
                            class="btn btn-sm btn-danger"
                            data-toggle="modal"
                            data-target="#deleteModal"
                            data-id="<?= (int)$urgence['id_urgence'] ?>">
                      <i class="fas fa-trash-alt"></i> Supprimer
                    </button>
                  </td>
                </tr>
              <?php endforeach ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Modal Bootstrap 4 de confirmation -->
<div class="modal fade" id="deleteModal" tabindex="-1" role="dialog" aria-labelledby="deleteModalTitle" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <form method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="deleteModalTitle">Confirmer la suppression</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Fermer">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Voulez-vous vraiment supprimer cette urgence ?
        <input type="hidden" name="id_urgence" id="id_urgence" value="">
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Annuler</button>
        <button type="submit" name="confirm_delete" class="btn btn-danger">Supprimer</button>
      </div>
    </form>
  </div>
</div>

<!-- JS (ordre important pour Bootstrap 4) -->
<script src="assets/js/jquery-3.6.0.min.js"></script>
<script src="assets/js/bootstrap.bundle.min.js"></script> <!-- inclut Popper -->
<script src="assets/js/jquery.slimscroll.js"></script>
<script src="assets/js/jquery.dataTables.min.js"></script>
<script src="assets/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/js/select2.min.js"></script>
<script src="assets/js/moment.min.js"></script>
<script src="assets/js/app.js"></script>

<!-- Remplir l'ID dans le modal (Bootstrap 4) -->
<script>
  $('#deleteModal').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);      // bouton qui a ouvert le modal
    var id = button.data('id');               // récupère data-id
    $('#id_urgence').val(id);                 // met l'id dans le champ hidden
  });
</script>

</body>
</html>
