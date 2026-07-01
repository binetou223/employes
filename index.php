<?php
function initialisationEmployes(): array
{
    $employes = [
        0 => [
            "nom" => "dia",
            "prenom" => "binetou",
            "matricule" => "046",
            "departement" => [
                "nom" => "gestion1",
                "code" => "57"
            ],
            "subordonnes" => [2]
        ],
        1 => [
            "nom" => "diop",
            "prenom" => "fatou",
            "matricule" => "033",
            "departement" => [
                "nom" => "informatique",
                "code" => "35"
            ],
            "subordonnes" => [2]
        ],
        2 => [
            "nom" => "samba",
            "prenom" => "ousmane",
            "matricule" => "053",
            "departement" => [
                "nom" => "city3",
                "code" => "37"
            ],
            "subordonnes" => []
        ]
    ];

    return $employes;
}

$employes = initialisationEmployes();
