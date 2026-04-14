<?php 
$json_dischi = file_get_contents("./dischi.json");

$dischi = json_decode($json_dischi, true);

$nuovo_disco = [
        'titolo' => $_POST['titolo'] ?? "",
        'artista' => $_POST['artista'] ?? "",
        'url_cover' => $_POST['url_cover'] ?? "",
        'anno_pubblicazione' => $_POST['anno_pubblicazione'] ?? "",
        'genere' => $_POST['genere'] ?? ""
    ];


if (isset($_POST['titolo']) && isset($_POST['artista'])) {
    $dischi[] = $nuovo_disco;
};

$json_dischi_updated = json_encode($dischi);

file_put_contents("./dischi.json", $json_dischi_updated);



?>