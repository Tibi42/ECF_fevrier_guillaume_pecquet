C'est une excellente idée pédagogique. En leur fournissant le "squelette" (M et V), tu les obliges à se concentrer uniquement sur le **C** du MVC et sur la "colle" (Wiring) entre les couches. C'est le meilleur moyen de vérifier s'ils ont compris le rôle du **Controller** en tant que chef d'orchestre.

Voici une proposition de sujet d'ECF (Évaluation en Cours de Formation) clé en main.

---

# 📝 Sujet d'ECF : "TechStore - Le Catalogue en Ligne"

## Contexte

Vous intégrez l'équipe de développement de "TechStore", un site de vente de matériel informatique.
Le "Lead Developer" a déjà créé la structure de la base de données (les Entités) et les maquettes HTML (les Templates).
Votre mission est de **développer la logique PHP (les Controllers)** pour rendre le site dynamique.

## Le Kit fourni (ce qui existe déjà)

### 1. Les 3 Entités (reliées entre elles)

- **`Categorie`** (ex: Ordinateurs, Périphériques)
    - _Relation : Une catégorie contient plusieurs produits._
- **`Produit`** (ex: Souris Gamer, Écran 4K)
    - _Relation : Un produit appartient à une catégorie et a plusieurs avis._
- **`Avis`** (ex: "Super écran", note: 5/5)
    - _Relation : Un avis appartient à un produit._

### 2. Les Templates (Vues)

Ils sont dans le dossier `templates/store/` :

- `categories.html.twig` : Attend une variable `categories` (liste).
- `produits_par_categorie.html.twig` : Attend une variable `categorie` (objet).
- `detail_produit.html.twig` : Attend une variable `produit` (objet).

---

## 🎯 Votre Mission (Travail à réaliser)

Vous devez créer un contrôleur nommé `StoreController` qui gère les 3 pages du site.

### Consigne 1 : La page d'accueil (Liste des catégories)

- **Route :** `/store`
- **Nom de la route :** `app_store_categories`
- **Logique :** Vous devez récupérer **toutes** les catégories en base de données via le `CategorieRepository`.
- **Affichage :** Rendre la vue `store/categories.html.twig` en lui passant les données.

### Consigne 2 : La liste des produits (Filtré par catégorie)

- **Route :** `/store/categorie/{id}`
- **Nom de la route :** `app_store_produits`
- **Logique :** Vous devez récupérer **une seule** catégorie grâce à son ID passé dans l'URL.
    - _Astuce : Symfony est intelligent, utilisez l'injection de dépendance ou le Repository._
- **Gestion d'erreur :** Si la catégorie n'existe pas, renvoyer une erreur 404.
- **Affichage :** Rendre la vue `store/produits_par_categorie.html.twig`.

### Consigne 3 : Le détail d'un produit

- **Route :** `/store/produit/{id}`
- **Nom de la route :** `app_store_detail`
- **Logique :** Récupérer le produit correspondant à l'ID.
- **Affichage :** Rendre la vue `store/detail_produit.html.twig`.

---

## 🛠️ Préparation pour le Formateur (Toi)

Voici les commandes et le code à préparer en amont pour générer le "dossier étudiant" à leur distribuer.

### 1. Création du projet source

```bash
composer create-project symfony/skeleton ecf_techstore
cd ecf_techstore
composer require webapp --no-interaction
```

### 2. Création des Entités (Copie/Colle ça dans tes fichiers)

**Entity/Categorie.php**

```php
// (Champs : nom (string), produits (OneToMany relation avec Produit))
// ... getters et setters standards
public function __toString(): string { return $this->nom; }
```

**Entity/Produit.php**

```php
// (Champs : nom (string), prix (float), description (text),
//  categorie (ManyToOne relation avec Categorie),
//  avis (OneToMany relation avec Avis))
```

**Entity/Avis.php**

```php
// (Champs : auteur (string), note (int), commentaire (text),
//  produit (ManyToOne relation avec Produit))
```

_(N'oublie pas de faire la migration et les fixtures pour qu'ils aient des données !)_
`php bin/console make:migration && php bin/console d:m:m`

### 3. Les Fixtures (Essentiel pour qu'ils aient de la matière)

Dans `DataFixtures/AppFixtures.php` :

```php
// Créer 3 catégories,
// Dans chaque catégorie, créer 5 produits
// Pour chaque produit, créer 2 avis
// Flush à la fin.
```

### 4. Les Templates (À mettre dans `templates/store/`)

**`categories.html.twig`**

```html
{% extends 'base.html.twig' %} {% block body %}
<h1>Nos Rayons</h1>
<ul>
    {% for cat in categories %}
    <li>
        <a href="{{ path('app_store_produits', {id: cat.id}) }}"
            >{{ cat.nom }}</a
        >
    </li>
    {% endfor %}
</ul>
{% endblock %}
```

**`produits_par_categorie.html.twig`**

```html
{% extends 'base.html.twig' %} {% block body %}
<h1>Rayon : {{ categorie.nom }}</h1>
<div class="list">
    {% for produit in categorie.produits %}
    <article>
        <h3>{{ produit.nom }} - {{ produit.prix }} €</h3>
        <a href="{{ path('app_store_detail', {id: produit.id}) }}"
            >Voir le détail</a
        >
    </article>
    {% else %}
    <p>Pas de produits ici.</p>
    {% endfor %}
</div>
<a href="{{ path('app_store_categories') }}">Retour</a>
{% endblock %}
```

**`detail_produit.html.twig`**

```html
{% extends 'base.html.twig' %} {% block body %}
<h1>{{ produit.nom }}</h1>
<p>{{ produit.description }}</p>
<p>Prix : {{ produit.prix }} €</p>

<h3>Avis clients</h3>
{% for avis in produit.avis %}
<div class="avis">
    <strong>{{ avis.auteur }} ({{ avis.note }}/5)</strong>
    <p>{{ avis.commentaire }}</p>
</div>
{% endfor %} {% endblock %}
```

---

## ✅ Grille d'évaluation suggérée

Voici les points techniques à vérifier dans leur code :

| Compétence                  | Critère de réussite                                                                                       | Points |
| :-------------------------- | :-------------------------------------------------------------------------------------------------------- | :----: |
| **Création Controller**     | Le fichier `StoreController.php` existe et étend `AbstractController`.                                    |   2    |
| **Routes**                  | Les annotations `#[Route]` sont correctes (URL et name).                                                  |   4    |
| **Injection de dépendance** | Utilisation de `CategorieRepository` et `ProduitRepository` dans les arguments des méthodes (Autowiring). |   5    |
| **Méthodes Repository**     | Utilisation correcte de `findAll()` et `find($id)`.                                                       |   4    |
| **Transmission Vue**        | La méthode `render()` est appelée avec le bon tableau de paramètres (`['cle' => $valeur]`).               |   3    |
| **Gestion erreur**          | (Bonus) Utilisation de `createNotFoundException` si l'ID n'existe pas ou typage strict.                   |   2    |
| **Total**                   |                                                                                                           | **20** |

**Conseil pédagogique :**
Si tu veux pimenter l'exercice, pour la route "Catégorie", tu peux leur demander (ou leur montrer après) qu'on peut injecter directement l'entité `Categorie $categorie` dans la méthode du contrôleur à la place de l'ID (le **ParamConverter** automatique de Symfony). C'est "magique" et ça leur montrera la puissance du framework.
