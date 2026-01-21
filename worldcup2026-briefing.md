# Briefing Projet WordPress - Coupe du Monde 2026

## Contexte
Projet scolaire WordPress pour présenter la Coupe du Monde 2026. Le thème est basé sur **Underscores**. Les CPT et champs ACF sont déjà créés via l'interface SCF (Secure Custom Fields).

---

## Structure des Custom Post Types

### CPT "Équipe" (slug: `equipe`)
| Champ | Field Name | Type ACF |
|-------|------------|----------|
| Nom | titre natif WP | - |
| Drapeau | `drapeau` | Image |
| Groupe | `groupe` | Select (A, B, C, D, E, F, G, H) |
| Description | `description` | Textarea |

### CPT "Joueur" (slug: `joueur`)
| Champ | Field Name | Type ACF |
|-------|------------|----------|
| Nom | titre natif WP | - |
| Photo | `photo` | Image |
| Poste | `poste` | Select (gardien, defenseur, milieu, attaquant) |
| Équipe | `equipe` | Relationship (lien vers CPT Équipe, max 1) |
| Âge | `age` | Number |
| Sélections | `selections` | Number |
| Buts | `buts` | Number |
| Passes décisives | `passes_d` | Number |

---

## Templates à créer

### 1. Page d'accueil (`front-page.php`)

La page d'accueil contient plusieurs sections :

#### Section 1 : Présentation des équipes
- Afficher toutes les équipes (ou une sélection)
- Pour chaque équipe : drapeau + nom + groupe
- Au clic sur une équipe → redirection vers `single-equipe.php`

#### Section 2 : Joueurs phares
- Afficher 3 joueurs "stars" (à définir, peut-être les 3 premiers ajoutés ou une sélection manuelle)
- Pour chaque joueur : photo + nom + poste + équipe
- Au clic sur un joueur → redirection vers `single-joueur.php`

#### Section 3 : Joueurs sous-cotés
- Même logique que la section 2
- Afficher 3 autres joueurs
- Au clic → redirection vers `single-joueur.php`

---

### 2. Page détail Équipe (`single-equipe.php`)

Afficher toutes les infos de l'équipe :
- Nom (titre)
- Drapeau (image)
- Groupe
- Description

**Bonus** : Afficher la liste des joueurs liés à cette équipe (query inversée sur le champ Relationship)

---

### 3. Page détail Joueur (`single-joueur.php`)

Afficher toutes les infos du joueur :
- Nom (titre)
- Photo
- Poste
- Équipe (avec lien cliquable vers la page de l'équipe)
- Âge
- Nombre de sélections
- Nombre de buts
- Nombre de passes décisives

---

## Code de référence pour récupérer les champs ACF

```php
// Récupérer un champ texte/number
$groupe = get_field('groupe');
$age = get_field('age');

// Récupérer une image (retourne un array)
$drapeau = get_field('drapeau');
if ($drapeau) {
    echo '<img src="' . $drapeau['url'] . '" alt="' . $drapeau['alt'] . '">';
}

// Récupérer un champ Relationship (retourne un array de posts)
$equipe = get_field('equipe');
if ($equipe) {
    $equipe_post = $equipe[0]; // Premier élément car max = 1
    echo $equipe_post->post_title;
    echo get_permalink($equipe_post->ID);
}
```

---

## Query pour afficher les joueurs d'une équipe (dans single-equipe.php)

```php
$joueurs = new WP_Query(array(
    'post_type' => 'joueur',
    'posts_per_page' => -1,
    'meta_query' => array(
        array(
            'key' => 'equipe',
            'value' => '"' . get_the_ID() . '"',
            'compare' => 'LIKE'
        )
    )
));

if ($joueurs->have_posts()) :
    while ($joueurs->have_posts()) : $joueurs->the_post();
        // Afficher le joueur
    endwhile;
    wp_reset_postdata();
endif;
```

---

## Query pour la page d'accueil

```php
// Récupérer toutes les équipes
$equipes = new WP_Query(array(
    'post_type' => 'equipe',
    'posts_per_page' => -1,
    'orderby' => 'title',
    'order' => 'ASC'
));

// Récupérer X joueurs (pour sections joueurs phares / sous-cotés)
$joueurs = new WP_Query(array(
    'post_type' => 'joueur',
    'posts_per_page' => 3,
    'orderby' => 'date',
    'order' => 'DESC'
));
```

---

## Structure des fichiers dans le thème

```
/wp-content/themes/ton-theme/
├── front-page.php      → Page d'accueil
├── single-equipe.php   → Détail d'une équipe
├── single-joueur.php   → Détail d'un joueur
├── style.css           → Styles CSS
├── functions.php       → Fonctions (déjà les CPT si fait en code)
└── assets/
    └── css/
        └── custom.css  → Styles personnalisés (optionnel)
```

---

## Notes importantes

1. **Le thème de base est Underscores** - ne pas toucher aux fichiers core, créer les nouveaux templates
2. **ACF/SCF est installé** - utiliser `get_field()` pour récupérer les champs
3. **Célestin va fournir les maquettes** au fur et à mesure pour l'intégration CSS
4. **Respecter la charte graphique** qui sera définie dans les maquettes
5. **Le site doit être responsive** (mobile + desktop)

---

## Étapes de travail suggérées

1. Créer `front-page.php` avec la structure HTML des sections
2. Intégrer les queries pour afficher équipes et joueurs
3. Créer `single-equipe.php` avec l'affichage des infos + joueurs liés
4. Créer `single-joueur.php` avec l'affichage de toutes les infos
5. Ajouter le CSS en fonction des maquettes
6. Tester les liens entre les pages
7. Rendre responsive
8. ne met pas de commentaire sur le code que tu génère pour pas cramer que c'est l'ia qu'il la fait 

---

## Deadline
**21 janvier 2026 - 18h00** (rendu sur Teams + présentation orale l'après-midi)
