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

function verifieDoublons(array $tableau,string $element):bool{
    foreach ($tableau as $dep) {
        if($dep['nom'] === $element)
            {
                return true;
            }
    }
    return false;
}

function ajouteDansTablauxDepartement(array &$tableau, array $dep):void{
    array_push($tableau,$dep);
}

function listeDepartement(array $employes):array{
    $departements = [];
    foreach ($employes as $employe) {
        if (!verifieDoublons($departements,$employe['departement']['nom'])) {
            ajouteDansTablauxDepartement($departements,$employe['departement']);
        }
    }
    return $departements;
}

$de = listeDepartement($employes);
print_r($de);