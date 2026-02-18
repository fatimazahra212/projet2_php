<?php
session_start();

// Initialisation du tableau de session s'il n'existe pas
if (!isset($_SESSION['vehicules'])) {
    $_SESSION['vehicules'] = [];
}

// Logique pour ajouter un véhicule (Sauvegarder)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'save') {
    $nouveauVehicule = [
        'id'        => uniqid(),
        'matricule' => $_POST['matricule'],
        'modele'    => $_POST['modele'],
        'marque'    => $_POST['marque'],
        'photo'     => 'https://via.placeholder.com/50' // Simulation d'upload
    ];
    $_SESSION['vehicules'][] = $nouveauVehicule;
}

// Logique pour supprimer
if (isset($_GET['delete'])) {
    foreach ($_SESSION['vehicules'] as $key => $v) {
        if ($v['id'] == $_GET['delete']) {
            unset($_SESSION['vehicules'][$key]);
        }
    }
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des Véhicules</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        #bloc1 { display: none; } /* Caché par défaut comme sur le schéma */
    </style>
</head>
<body class="bg-light p-4">

<div class="container bg-white p-4 shadow-sm rounded">
    <h2 class="mb-4">Application de Gestion des Véhicules d'une Agence de Location</h2>

    <button class="btn btn-primary mb-4" onclick="toggleBloc1()">Nouveau Véhicule</button>

    <div id="bloc1" class="card mb-4 border-primary">
        <div class="card-body">
            <h5 class="card-title text-primary">Ajouter un véhicule</h5>
            <form method="POST" class="row g-3">
                <input type="hidden" name="action" value="save">
                <div class="col-md-3">
                    <label class="form-label">Matricule</label>
                    <input type="text" name="matricule" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Modèle</label>
                    <select name="modele" class="form-select">
                        <option>SUV</option>
                        <option>Berline</option>
                        <option>Citadine</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Marque</label>
                    <select name="marque" class="form-select">
                        <option>Dacia</option>
                        <option>Renault</option>
                        <option>Peugeot</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Photo</label>
                    <input type="file" class="form-control">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-success">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>

    <div class="row mb-3 align-items-center">
        <div class="col-auto">
            <h4 class="mb-0">Détails</h4>
        </div>
        <div class="col-md-4 ms-auto">
            <div class="input-group">
                <span class="input-group-text">Filtrer Marque:</span>
                <input type="text" id="filterMarque" class="form-control" placeholder="Rechercher..." onkeyup="filterTable()">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="vehiculeTable">
            <thead class="table-dark">
                <tr>
                    <th>Photo</th>
                    <th>Matricule</th>
                    <th>Modèle</th>
                    <th>Marque</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($_SESSION['vehicules'])): ?>
                    <tr><td colspan="5" class="text-center">Aucun véhicule enregistré.</td></tr>
                <?php else: ?>
                    <?php foreach ($_SESSION['vehicules'] as $v): ?>
                    <tr>
                        <td class="text-center"><img src="<?= $v['photo'] ?>" width="40" class="rounded shadow-sm"></td>
                        <td><?= htmlspecialchars($v['matricule']) ?></td>
                        <td><?= htmlspecialchars($v['modele']) ?></td>
                        <td><?= htmlspecialchars($v['marque']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-warning">Edit</button>
                            <a href="?delete=<?= $v['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ?')">Delete</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    // Fonction pour afficher/cacher le bloc 1
    function toggleBloc1() {
        const bloc1 = document.getElementById('bloc1');
        bloc1.style.display = (bloc1.style.display === 'none' || bloc1.style.display === '') ? 'block' : 'none';
    }

    // Fonction de filtrage dynamique (Bloc 2 -> Bloc 3)
    function filterTable() {
        let input = document.getElementById("filterMarque").value.toUpperCase();
        let table = document.getElementById("vehiculeTable");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let td = tr[i].getElementsByTagName("td")[3]; // Colonne Marque
            if (td) {
                let txtValue = td.textContent || td.innerText;
                tr[i].style.display = txtValue.toUpperCase().indexOf(input) > -1 ? "" : "none";
            }
        }
    }
</script>

</body>
</html>