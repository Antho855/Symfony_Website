# SAE3.01 - Développement d’une application

## Auteurs : Floriant BARDIN (bard0049), Thomas DENOYELLE (deno0021, ToMaTo), Anthony LOR (lor0041), Constantin LYFOUNG (lyfo0002),  Matheo SEURAT (seur0021)

## Présentation du projet : CoLive

CoLive est une plateforme en ligne unique conçue spécifiquement pour les étudiants en alternance
qui doivent souvent payer deux loyers, car leur université et leur entreprise ne sont pas
dans la même ville. Ces étudiants cherchent à partager des espaces de vie avec d’autres personnes.
Notre objectif est de leur fournir une expérience fluide pour trouver, proposer et gérer des co-locations avec d’autres.
Les fonctionnalités clés :
 - Propose votre espace : Partagez votre espace de vie avec d’autres personnes qui cherchent
un endroit où séjourner. Que ce soit un petit appartement studio ou une maison partagée,
notre plateforme vous permet de décrire votre espace, y compris les équipements tels que
le Wi-Fi, les installations de lessive et plus.
 - Recherche des espaces : Filtrez parmi une liste soignée d’espaces de co-living disponibles,
en fonction de votre localisation, du prix et des équipements. Entamez une conversation
directe avec l’hôte pour discuter de son espace.
 - Avis et évaluations : Lisez les avis des précédents hôtes ou occupants pour obtenir une
idée de ce que vous pouvez attendre. Laissez votre propre avis après avoir séjourné dans
un espace de co-living pour aider les autres à prendre des décisions informées.
 - Outils de communication : Utilisez notre système de messagerie intégré pour communiquer
avec d’autres utilisateurs, partager des photos et discuter des détails de votre séjour.

## Installation / Configuration

### Installation par `Composer`

Lancer `composer install` pour installer [PHP Coding Standards Fixer](https://cs.symfony.com/) et le configurer dans PhpStorm (le fichier `.php-cs-fixer.php` contient les règles personnalisées basées sur la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html))

### Base de données

Copier le fichier `.env` en `.env.local` et modifier le pour ajuster la configuration du serveur de base de données.

## Serveur Web local

Lancez le serveur Web local avec cette commande :
```bash
composer start
```

### Accès au serveur Web
Naviguez alors à partir de cette adresse : <http://localhost:8000/>

## Style de codage

Le code suit la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html) :
- il peut être contrôlé avec
    ```bash
    composer test:cs
    ```
- il peut être reformaté automatiquement avec
    ```bash
    composer fix:cs
    ```

## Dashboard & User administrateur

Pour gérer de façon plus simple les différentes données dans la base de données,
nous avons le back-office ùu nous pouvons établir des opérations du CRUD.

Pour y accéder, il faut être connecté et avoir le rôle : ROLE_ADMIN
Pour tester voici un user :
```
Tony Stark

Email : root@example.com
Mot de passe : test
```
