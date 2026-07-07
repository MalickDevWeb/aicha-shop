<?php
session_start();

if (!isset($_SESSION["panier"])) {
    $_SESSION["panier"] = [];
}

$action = $_POST["action"] ?? "";

if ($action === "add") {
    $id = (int)$_POST["id"];
    $nom = $_POST["nom"];
    $prix = (float)$_POST["prix"];
    $image = $_POST["image"];
    $quantite = (int)$_POST["quantite"];
    
    $found = false;
    foreach ($_SESSION["panier"] as &$item) {
        if ($item["id"] === $id) {
            $item["quantite"] += $quantite;
            $found = true;
            break;
        }
    }
    
    if (!$found) {
        $_SESSION["panier"][] = [
            "id" => $id,
            "nom" => $nom,
            "prix" => $prix,
            "image" => $image,
            "quantite" => $quantite
        ];
    }
} elseif ($action === "remove") {
    $index = (int)$_POST["index"];
    if (isset($_SESSION["panier"][$index])) {
        array_splice($_SESSION["panier"], $index, 1);
    }
} elseif ($action === "clear") {
    $_SESSION["panier"] = [];
}

// Calculate total items
$total_items = 0;
foreach ($_SESSION["panier"] as $item) {
    $total_items += $item["quantite"];
}

echo json_encode(["status" => "success", "total_items" => $total_items]);
