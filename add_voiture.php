<?php
  require_once 'marque.php';
  require_once 'modele.php';
  require_once 'voiture.php';
  require_once 'couleur.php';

  $marque = new Marque();
  $marques = $marque->readAll();

  $modeles = [];
  if (isset($_POST['marque']) && $_POST['marque'] != '') {
      $modele = new Modele();
      $modeles = $modele->readByMarque($_POST['marque']);
  }

  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enregistre'])){
    extract($_POST);
    $voiture = new Voiture();
    $voiture->create($matricule, $couleur, $num_cartegrise, $annee, $modele_id);
  }


  ?>

  <form method="POST">
    <link rel="stylesheet" href="style.css">
    Matricule: <input type="text" name="matricule" required value="<?php echo isset($_POST['matricule'])?$_POST['matricule']:""; ?>"><br>

    Couleur: 
    <select name="couleur" required>
      <option value="">Choisissez une couleur</option>
      <?php foreach($couleurs as $couleur){ 
        $selectedColor = $couleur === $_POST['couleur']?'selected':"";
        ?>
        <option <?php echo $selectedColor ?> value="<?php echo $couleur; ?>"><?php echo $couleur; ?></option>
      <?php } ?>
    </select><br>

    Numéro carte grise: <input type="text" name="num_cartegrise" required value="<?php echo isset($_POST['num_cartegrise'])?$_POST['num_cartegrise']:""; ?>"><br>

    Année: 
    <select name="annee" required>
      <option value="">Sélectionnez une année</option>
      <?php foreach($annees as $an){ 
        $selectedAn = intval($an) === intval($_POST['annee'])?'selected':"";
        ?>
        <option <?php echo $selectedAn ?> value="<?php echo $an ?>"><?php echo $an ?></option>
      <?php } ?>
    </select><br>

    Marque :
    <select name="marque" required onchange="this.form.submit()">
      <option value="">Choisissez une marque</option>
      <?php foreach($marques as $m){ ?>
        <option value="<?php echo $m['id']; ?>" 
          <?php if(isset($_POST['marque']) && $_POST['marque'] == $m['id']) echo 'selected'; ?>>
          <?php echo $m['libelle']; ?>
        </option>
      <?php } ?>
    </select><br>

    Modèle :
    <select name="modele_id" required>
      <option value="">Sélectionnez un modèle</option>
      <?php foreach($modeles as $mod){ ?>
        <option value="<?php echo $mod['id']; ?>"><?php echo $mod['libelle']; ?></option>
      <?php } ?>
    </select><br>

    <button type="submit" name="enregistre">Enregistrer</button>
  </form>
