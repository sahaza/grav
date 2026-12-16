---
title: Typographie
menu: Typographie
metadata:
  description: 'Découvrez la typographie du thème Quark 2 de Grav : titres, paragraphes, listes, tableaux, citations et alertes Markdown en français.'
  keywords: 'typographie, markdown, grav, quark, mise en page, css'
  robots: 'index, follow, max-image-preview:large'
  og:title: 'Typographie — Démonstration Markdown et composants du thème Quark 2'
  twitter:card: 'summary_large_image'
seo:
  type: article
---

> [!NOTE]
> Quark 2 est le thème par défaut de Grav 2.0. Il utilise [Blades CSS](https://blades.ninja/) (le successeur activement maintenu de Pico CSS) comme fondation sans classe, surmonté d'un système de design inspiré de Cal.com. Toutes les capacités de Blades sont documentées dans les [Docs officielles de Blades CSS](https://blades.ninja/#docs).

Le [thème Quark 2](https://github.com/getgrav/grav-theme-quark2) est le nouveau défaut de Grav, remplaçant le thème Quark (1.x) longtemps utilisé. Il associe une palette purement en niveaux de gris à **Cal Sans** pour l'affichage et **Inter** pour le texte courant (tous deux hébergés localement), des icônes Font Awesome 7, et une apparence auto/clair/sombre qui persiste dans le navigateur de l'utilisateur. Le système de mise en page repose sur CSS Grid et des propriétés personnalisées modernes plutôt qu'une grille de framework.

### Titres

Quark 2 utilise **Cal Sans** pour les titres d'affichage et traite `h1` / `h2` distinctement — `h1` est affiché avec un poids plus léger tandis que `h2` est plus gras et reçoit une petite barre d'accent pour marquer les ruptures de section. `h6` est rendu comme un libellé d'accroche en capitales.

# Titre H1 — aéré, poids d'affichage

## Titre H2 — affirmé, avec barre d'accent

### Titre H3 — titre de section principal

#### Titre H4

##### Titre H5

###### Titre H6 — accroche en capitales

```markdown
# Titre H1
## Titre H2
### Titre H3
#### Titre H4
##### Titre H5
###### Titre H6
```

### Paragraphes

Le texte courant est composé en **Inter** à 16px avec une hauteur de ligne de 1,7 et un espacement subtil. Les liens adoptent la **couleur d'accent** du thème — par défaut un charbon retenu, mais configurable vers n'importe quel hexadécimal via `Thèmes → Quark 2 → Couleur d'accent`.

Lorem ipsum dolor sit amet, consectetur [adipiscing elit. Praesent risus leo, dictum in vehicula sit amet](#), feugiat tempus tellus. Duis quis sodales risus. Etiam euismod ornare consequat.

Un texte d'exemple en français : le CMS Grav facilite la création de sites rapides sans base de données. Chaque page est un simple fichier Markdown, ce qui rend l'édition et la publication extrêmement simples.

### Éléments sémantiques Markdown

**Gras** `**Gras**`

_Italique_ `_Italique_`

~~Supprimé~~ `~~Supprimé~~`

`Code en ligne` `` `Code en ligne` ``

### Éléments sémantiques HTML

<abbr>I18N</abbr> `<abbr>`

<cite>Citation</cite> `<cite>`

<kbd>Ctrl + S</kbd> `<kbd>`

Texte<sup>En exposant</sup> `<sup>`

Texte<sub>En indice</sub> `<sub>`

<u>Souligné</u> `<u>`

<mark>Surligné</mark> `<mark>`

<time>20:14</time> `<time>`

<var>x = y + 2</var> `<var>`

### Bloc de citation

> L'avancée de la technologie repose sur le fait de la rendre si bien intégrée qu'on ne la remarque même plus, au point qu'elle fasse partie de la vie quotidienne.
>
> <cite>— Bill Gates</cite>

```markdown
> L'avancée de la technologie repose sur le fait de la rendre si bien intégrée
> qu'on ne la remarque même plus, au point qu'elle fasse partie de la vie quotidienne.
>
> <cite>— Bill Gates</cite>
```

### Liste non ordonnée

* élément 1
* élément 2
    * élément 2.1
    * élément 2.2
    * élément 2.3
* élément 3

```markdown
* élément 1
* élément 2
    * élément 2.1
    * élément 2.2
    * élément 2.3
* élément 3
```

### Liste ordonnée

1. élément 1
1. élément 2
    1. élément 2.1
    1. élément 2.2
    1. élément 2.3
1. élément 3

```markdown
1. élément 1
1. élément 2
    1. élément 2.1
    1. élément 2.2
    1. élément 2.3
1. élément 3
```

### Tableau

| Nom                         | Genre                         | Date de sortie       |
| :-------------------------- | :---------------------------: | -------------------: |
| Les Évadés                  | Crime, Drame                  | 14 octobre 1994      |
| Le Parrain                  | Crime, Drame                  | 24 mars 1972         |
| La Liste de Schindler       | Biographie, Drame, Histoire   | 4 février 1994       |
| Seven                       | Crime, Drame, Mystère        | 22 septembre 1995   |

```markdown
| Nom                         | Genre                         | Date de sortie       |
| :-------------------------- | :---------------------------: | -------------------: |
| Les Évadés                  | Crime, Drame                  | 14 octobre 1994      |
| Le Parrain                  | Crime, Drame                  | 24 mars 1972         |
| La Liste de Schindler       | Biographie, Drame, Histoire   | 4 février 1994       |
| Seven                       | Crime, Drame, Mystère        | 22 septembre 1995   |
```

### Alertes

Grav 2.0 remplace l'ancien plugin `markdown-notices` par [`github-markdown-alerts`](https://github.com/trilbymedia/grav-plugin-github-markdown-alerts), qui rend les [alertes Markdown façon GitHub](https://docs.github.com/fr/get-started/writing-on-github/getting-started-with-writing-and-formatting-on-github/basic-writing-and-formatting-syntax#alerts). Cinq types sont disponibles, chacun avec une bande d'accent, une icône et un libellé :

> [!NOTE]
> Met en évidence une information que les utilisateurs devraient prendre en compte, même en survolant rapidement.

> [!TIP]
> Information facultative pour aider l'utilisateur à réussir.

> [!IMPORTANT]
> Information cruciale nécessaire pour que les utilisateurs réussissent.

> [!WARNING]
> Contenu critique exigeant une attention immédiate en raison de risques potentiels.

> [!CAUTION]
> Conséquences négatives potentielles d'une action.

```markdown
> [!NOTE]
> Met en évidence une information que les utilisateurs devraient prendre en compte.

> [!TIP]
> Information facultative pour aider l'utilisateur à réussir.

> [!IMPORTANT]
> Information cruciale nécessaire pour que les utilisateurs réussissent.

> [!WARNING]
> Contenu critique exigeant une attention immédiate en raison de risques potentiels.

> [!CAUTION]
> Conséquences négatives potentielles d'une action.
```
