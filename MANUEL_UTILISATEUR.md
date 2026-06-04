# Manuel utilisateur -- Gala CREM

## Table des matieres

1. [Presentation generale](#1-presentation-generale)
2. [Acces a l'application](#2-acces-a-lapplication)
3. [Parcours participant -- Choix de table](#3-parcours-participant----choix-de-table)
4. [Interface Vente -- Inscription sur place](#4-interface-vente----inscription-sur-place)
5. [Administration -- Tableau de bord](#5-administration----tableau-de-bord)
6. [Administration -- Gestion des inscrits](#6-administration----gestion-des-inscrits)
7. [Administration -- Plan de salle](#7-administration----plan-de-salle)
8. [Administration -- Configuration de l'edition](#8-administration----configuration-de-ledition)
9. [Administration -- Exports](#9-administration----exports)
10. [Roles et droits d'acces](#10-roles-et-droits-dacces)
11. [Questions frequentes](#11-questions-frequentes)

---

## 1. Presentation generale

Gala CREM est une application web de gestion du gala annuel du CREM. Elle couvre l'ensemble du cycle d'organisation :

- Inscription des participants (sur place ou en amont)
- Attribution des places aux tables
- Suivi des paiements
- Gestion des regimes alimentaires et allergies
- Export des donnees pour l'organisation le jour J

L'application s'adresse a trois profils d'utilisateurs :

| Profil | Role |
|--------|------|
| **Participant** | Choisit sa table via un identifiant personnel |
| **Vente** | Inscrit les participants sur place le jour du gala |
| **Administrateur** | Configure l'evenement, gere les inscrits, les tables et les exports |

---

## 2. Acces a l'application

### 2.1. Connexion

L'authentification se fait exclusivement via un compte Google.

1. Acceder a la page de connexion.
2. Cliquer sur **Se connecter avec Google**.
3. Selectionner ou saisir le compte Google autorise.
4. L'application redirige automatiquement vers l'interface correspondant au role du compte (administration ou vente).

Les adresses e-mail autorisees sont configurees par l'administrateur technique. Seuls les comptes Google figurant dans la liste des administrateurs ou des vendeurs peuvent se connecter.

### 2.2. Deconnexion

Cliquer sur le bouton **Deconnexion** present dans la barre de navigation de l'interface d'administration ou de vente.

### 2.3. Acces participant (sans connexion)

Les participants n'ont pas besoin de compte. Ils accedent a l'interface publique de choix de table directement depuis la page d'accueil du site, a l'aide de leur identifiant personnel.

---

## 3. Parcours participant -- Choix de table

Ce parcours est accessible a tout participant disposant d'un identifiant a 6 caracteres, communique apres son inscription.

### 3.1. Identification

1. Se rendre sur la page d'accueil de l'application.
2. Saisir l'identifiant a 6 caracteres (lettres majuscules et chiffres) dans le champ prevu.
3. Cliquer sur **Valider**.

Si l'identifiant est reconnu et que la phase de choix de table est ouverte, l'application affiche le plan de salle interactif. Dans le cas contraire, un message d'erreur s'affiche.

### 3.2. Selection d'une table

Le plan de salle presente l'ensemble des tables sous forme de cartes numerotees. Chaque table est coloree selon sa disponibilite :

| Couleur | Signification |
|---------|---------------|
| **Vert** | Table disponible (3 places ou plus) |
| **Orange** | Table presque complete (1 ou 2 places restantes) |
| **Rouge** | Table complete (aucune place disponible, selection impossible) |
| **Bleu** | Table actuellement attribuee au participant |

Pour choisir une table :

1. Cliquer sur une table disponible (verte ou orange).
2. Une fenetre de confirmation apparait, indiquant le numero de table et le nombre de places restantes.
3. Confirmer le choix.

Si le participant avait deja une table attribuee, l'ancienne attribution est automatiquement remplacee par la nouvelle.

### 3.3. Confirmation

Apres validation du choix, une page de confirmation s'affiche avec :

- Le numero de la table attribuee
- La liste des autres personnes inscrites a la meme table

Le participant peut revenir a la page de selection pour modifier son choix tant que la phase de choix de table reste ouverte.

---

## 4. Interface Vente -- Inscription sur place

L'interface Vente est destinee au personnel charge de l'accueil et de l'inscription des participants le jour du gala.

### 4.1. Acceder a l'interface

Apres connexion avec un compte autorise pour la vente, l'application redirige automatiquement vers l'interface d'inscription.

### 4.2. Liste des inscriptions

La page d'accueil de l'interface Vente affiche la liste des inscriptions recentes, paginee par groupes de 50.

Un champ de recherche permet de retrouver un participant par :

- Nom
- Prenom
- Identifiant (code a 6 caracteres)

### 4.3. Inscrire un nouveau participant

1. Cliquer sur **Nouvelle inscription**.
2. Remplir le formulaire :

| Champ | Obligatoire | Description |
|-------|:-----------:|-------------|
| Prenom | Oui | Prenom du participant |
| Nom | Oui | Nom de famille |
| E-mail | Non | Adresse e-mail du participant |
| Regime alimentaire | Non | Vegetarien, sans gluten, etc. |
| Allergies | Non | Allergies alimentaires specifiques |
| Categorie | Oui | Type de tarif (ex. Adulte, Enfant) |
| Mode de paiement | Oui | Especes, Cheque ou Carte bancaire |

3. Cliquer sur **Enregistrer**.

L'application genere automatiquement un identifiant unique a 6 caracteres pour le participant. Cet identifiant est affiche sur la fiche de l'inscrit et sert pour le choix de table.

Si la categorie choisie est gratuite, le statut de paiement est automatiquement positionne sur "Gratuit" et aucun mode de paiement n'est demande.

### 4.4. Consulter une inscription

Cliquer sur le nom d'un participant dans la liste pour afficher sa fiche complete, incluant son identifiant.

### 4.5. Modifier une inscription

1. Depuis la fiche ou la liste, cliquer sur **Modifier**.
2. Ajuster les champs souhaites.
3. Cliquer sur **Enregistrer**.

### 4.6. Supprimer une inscription

1. Depuis la fiche ou la liste, cliquer sur **Supprimer**.
2. Confirmer la suppression.

La suppression est definitive. Si le participant etait attribue a une table, la place est liberee.

---

## 5. Administration -- Tableau de bord

Le tableau de bord est la page d'accueil de l'interface d'administration. Il offre une vue d'ensemble de l'edition en cours.

### 5.1. Indicateurs generaux

- **Nombre total d'inscrits** par rapport a la capacite totale (avec barre de progression)
- **Inscrits avec table** : nombre de participants ayant deja choisi une table
- **Inscrits sans table** : nombre de participants n'ayant pas encore de table
- **Places restantes** : nombre de sieges encore disponibles

### 5.2. Etat des phases

Le tableau de bord indique si les deux phases de l'evenement sont ouvertes ou fermees :

- **Phase d'inscription** : controle l'acces a l'inscription manuelle
- **Phase de choix de table** : controle l'acces au portail public de selection de table

### 5.3. Repartition par categorie

Tableau detaillant le nombre d'inscrits par categorie tarifaire (ex. Adulte, Enfant, Invite d'honneur).

### 5.4. Repartition par statut de paiement

Tableau indiquant le nombre d'inscrits par statut :

| Statut | Description |
|--------|-------------|
| **Paye** | Paiement recu |
| **En attente** | Paiement non encore percu |
| **Gratuit** | Categorie exoneree de paiement |

### 5.5. Etat des tables

Synthese du remplissage des tables :

- Nombre de tables completes
- Nombre de tables partiellement remplies
- Nombre de tables vides

### 5.6. Regimes alimentaires

Liste des regimes alimentaires declares par les participants, regroupes par type.

---

## 6. Administration -- Gestion des inscrits

### 6.1. Liste des inscrits

Accessible depuis le menu **Inscrits**, cette page affiche l'ensemble des participants enregistres, pagines par groupes de 50.

### 6.2. Filtrer et rechercher

Plusieurs filtres sont disponibles :

| Filtre | Description |
|--------|-------------|
| **Recherche textuelle** | Nom, prenom ou adresse e-mail |
| **Categorie** | Filtrer par categorie tarifaire |
| **Statut de paiement** | Paye, En attente ou Gratuit |
| **Sans table** | Afficher uniquement les inscrits sans table attribuee |

Les filtres sont cumulables.

### 6.3. Ajouter un inscrit

1. Cliquer sur **Ajouter un inscrit**.
2. Remplir le formulaire :

| Champ | Obligatoire | Description |
|-------|:-----------:|-------------|
| Prenom | Oui | Prenom du participant |
| Nom | Oui | Nom de famille |
| E-mail | Oui | Adresse e-mail |
| Regime alimentaire | Non | Contrainte alimentaire |
| Categorie | Oui | Categorie tarifaire |
| Statut de paiement | Oui | Paye, En attente ou Gratuit |
| Table | Non | Attribution directe a une table |

3. Cliquer sur **Enregistrer**.

Un identifiant unique est genere automatiquement.

### 6.4. Modifier un inscrit

1. Dans la liste, cliquer sur **Modifier** en regard du participant.
2. Ajuster les informations souhaitees, y compris la table et le statut de paiement.
3. Cliquer sur **Enregistrer**.

### 6.5. Supprimer un inscrit

1. Cliquer sur **Supprimer** en regard du participant.
2. Confirmer la suppression.

La suppression est definitive et libere la place a la table si le participant en avait une.

---

## 7. Administration -- Plan de salle

### 7.1. Vue d'ensemble

La page **Tables** presente l'ensemble des tables sous forme de cartes. Chaque carte indique :

- Le numero de la table
- Le nombre de places occupees par rapport a la capacite
- La liste des participants attribues a cette table

Le code couleur des cartes est le suivant :

| Couleur | Signification |
|---------|---------------|
| **Gris** | Table vide |
| **Jaune** | Table partiellement remplie |
| **Vert** | Table complete |

Cliquer sur une carte pour deplier la liste detaillee des participants.

### 7.2. Retirer un participant d'une table

1. Deplier la carte de la table concernee.
2. Cliquer sur **Retirer** a cote du nom du participant.
3. Le participant perd son attribution de table mais reste inscrit.

### 7.3. Deplacer un participant

1. Deplier la carte de la table concernee.
2. Cliquer sur **Deplacer** a cote du nom du participant.
3. Selectionner la table de destination parmi les tables disposant de places libres.
4. Confirmer le deplacement.

Le systeme empeche le deplacement vers une table complete.

---

## 8. Administration -- Configuration de l'edition

### 8.1. Parametres de l'edition

Accessible depuis le menu **Edition**, cette page permet de configurer les parametres de l'edition en cours.

| Parametre | Description |
|-----------|-------------|
| **Date** | Date de l'evenement |
| **Lieu** | Lieu de l'evenement |
| **Nombre de tables** | Nombre total de tables disponibles (defaut : 74) |
| **Places par table** | Nombre de sieges par table (defaut : 9) |
| **Inscriptions ouvertes** | Active ou desactive la phase d'inscription manuelle |
| **Choix de table ouvert** | Active ou desactive le portail public de choix de table |

Apres modification, cliquer sur **Enregistrer**.

Lorsque le nombre de tables est augmente, les nouvelles tables sont creees automatiquement. Il n'est pas possible de reduire le nombre de tables (pour eviter toute perte de donnees).

### 8.2. Gestion des categories tarifaires

Les categories definissent les differents tarifs applicables aux participants.

#### Ajouter une categorie

1. Dans la section **Categories**, remplir les champs :
   - **Nom** : intitule de la categorie (ex. "Adulte", "Enfant", "Invite d'honneur")
   - **Prix** : montant en euros
   - **Gratuit** : cocher si la categorie est exoneree de paiement (le prix est alors ignore)
2. Cliquer sur **Ajouter**.

#### Modifier une categorie

1. Cliquer sur **Modifier** en regard de la categorie.
2. Ajuster le nom, le prix ou le statut gratuit.
3. Cliquer sur **Enregistrer**.

#### Supprimer une categorie

1. Cliquer sur **Supprimer** en regard de la categorie.
2. Confirmer la suppression.

La suppression n'est possible que si aucun participant n'est rattache a cette categorie. Dans le cas contraire, il faut d'abord reassigner les participants concernes a une autre categorie.

---

## 9. Administration -- Exports

L'application permet d'exporter les donnees au format Excel (XLSX) pour exploitation externe (impression, partage, archivage).

Trois exports sont disponibles :

### 9.1. Liste des inscrits

**Menu** : Exports > Inscrits

Contenu du fichier :

| Colonne | Description |
|---------|-------------|
| Nom | Nom de famille |
| Prenom | Prenom |
| E-mail | Adresse e-mail |
| Categorie | Categorie tarifaire |
| Prix | Montant du en euros |
| Table | Numero de table (vide si non attribue) |
| Statut paiement | Paye, En attente ou Gratuit |
| Regime alimentaire | Contrainte alimentaire declaree |

Les donnees sont triees par nom de famille.

### 9.2. Plan de salle

**Menu** : Exports > Plan de salle

Contenu du fichier :

| Colonne | Description |
|---------|-------------|
| Table | Numero de table |
| Nom | Nom de famille du participant |
| Prenom | Prenom du participant |
| Categorie | Categorie tarifaire |
| Occupation | Nombre de places occupees sur le total (ex. 7/9) |

Les donnees sont triees par numero de table. Les tables vides sont incluses dans l'export.

### 9.3. Regimes alimentaires

**Menu** : Exports > Regimes alimentaires

Contenu du fichier :

| Colonne | Description |
|---------|-------------|
| Regime | Type de regime alimentaire |
| Nom | Nom de famille |
| Prenom | Prenom |
| Table | Numero de table |

Seuls les participants ayant declare un regime alimentaire apparaissent dans cet export. Les donnees sont triees par type de regime puis par nom.

---

## 10. Roles et droits d'acces

### 10.1. Matrice des droits

| Fonctionnalite | Participant | Vente | Administrateur |
|----------------|:-----------:|:-----:|:--------------:|
| Choix de table (portail public) | Oui | -- | -- |
| Inscription sur place | -- | Oui | Oui |
| Tableau de bord | -- | -- | Oui |
| Gestion des inscrits | -- | -- | Oui |
| Gestion des tables | -- | -- | Oui |
| Configuration de l'edition | -- | -- | Oui |
| Exports Excel | -- | -- | Oui |

### 10.2. Attribution des roles

Les roles sont determines par l'adresse e-mail du compte Google utilise pour la connexion :

- **Administrateur** : l'adresse e-mail figure dans la variable de configuration `ADMIN_EMAILS`
- **Vente** : l'adresse e-mail figure dans la variable de configuration `VENTE_EMAILS`

Un meme compte peut cumuler les deux roles. Dans ce cas, il accede a l'interface d'administration par defaut, mais peut egalement utiliser l'interface Vente.

La modification de ces listes est reservee a l'administrateur technique ayant acces a la configuration du serveur.

---

## 11. Questions frequentes

### Un participant a perdu son identifiant, comment le retrouver ?

Dans l'interface d'administration, rechercher le participant par son nom dans la section **Inscrits**. L'identifiant a 6 caracteres est affiche sur sa fiche. Depuis l'interface Vente, utiliser la recherche par nom puis consulter la fiche du participant.

### Comment fermer le choix de table avant l'evenement ?

Aller dans **Edition**, desactiver l'option **Choix de table ouvert**, puis enregistrer. Les participants ne pourront plus acceder au portail de selection.

### Un participant veut changer de table, comment faire ?

Deux possibilites :
- Le participant peut lui-meme modifier son choix depuis le portail public tant que la phase de choix de table est ouverte.
- Un administrateur peut deplacer le participant depuis la page **Tables** de l'interface d'administration.

### Comment ajouter des tables supplementaires ?

Aller dans **Edition**, augmenter le **Nombre de tables**, puis enregistrer. Les nouvelles tables sont creees automatiquement.

### Comment modifier le prix d'une categorie ?

Aller dans **Edition**, section **Categories**, cliquer sur **Modifier** en regard de la categorie concernee, ajuster le prix et enregistrer. Ce changement n'affecte pas retroactivement le statut de paiement des participants deja inscrits.

### Peut-on supprimer une categorie qui a des inscrits ?

Non. Il faut d'abord reassigner tous les participants de cette categorie vers une autre categorie, puis supprimer la categorie devenue vide.

### Comment obtenir la liste des regimes alimentaires pour le traiteur ?

Utiliser l'export **Regimes alimentaires** (menu Exports). Le fichier Excel obtenu peut etre transmis directement au traiteur.

### Est-il possible de revenir sur une suppression ?

Non. Toute suppression (inscrit ou categorie) est definitive. Il est recommande d'effectuer un export avant toute operation de suppression importante.

### Comment savoir combien de places restent disponibles ?

Le tableau de bord affiche en temps reel le nombre de places restantes, ainsi qu'une barre de progression indiquant le taux de remplissage global.

### Que se passe-t-il si un participant tente de choisir une table complete ?

Le systeme empeche la selection. Les tables completes apparaissent en rouge et ne sont pas cliquables dans le portail de choix de table.

---

*Document genere pour l'application Gala CREM.*
