<?php

const AVAILABLE_LANGUAGES = ['fr', 'en', 'de'];
const DEFAULT_LANGUAGE = 'fr';

// Couleurs qu'on peut choisir : seule source de ces limites.
// InputValidator.php les utilise pour valider le formulaire, et
// color-picker.php les transmet à colorPicker.js par des attributs data-*.
const LIMITS = [
    'h' => [0, 360], // teinte en degrés
    's' => [0, 70],  // saturation en %
    'v' => [10, 95], // luminosité en %
];

// Taille maximale (2 MB)
const MAX_IMG_SIZE = 2 * 1024 * 1024;

// Types d'images autorisés : type MIME => extension
const ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];


const CATEGORIES = ['top', 'bottom', 'jacket', 'accessory', 'shoes']; // As stored in the database
const ALL_SEASON_IDS = ['winter' => 1, 'spring' => 2, 'summer' => 3, 'autumn' => 4, 'all' => 5]; // As stored in the database
const SEASON_TEMPERATURE_MARGIN = 5; // Plage affichée d'une saison : température moyenne ± 5°C

const ALGORITHM_TEMPERATURE = 0.3; // Part de de hasard dans la génération d'outfits (0 = très conservateur, 1 = très aléatoire)
const RATE_IMPORTANCE = 0.2; // Poids de la note utilisateur [0,1]
const NULL_CANDIDATE = 0.4; // score de couleur et de saison pour le candidat "aucun vêtement"
const SUMMER_JACKET_PROBABILITY = 0.15; // Part des tenues d'été où une veste peut être proposée [0,1]
