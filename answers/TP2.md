# TP n°2 : formulaires

## Exercice 1

**Question 1.** Non, les noms ne sont pas les mêmes. `migrate:fresh` supprime toutes les tables et les recrée, donc les anciens tickets disparaissent. Ensuite `--seed` relance la factory, et `fake()` choisit un nouveau nom au hasard pour chaque ticket. Il y a toujours 8 tickets, car ce nombre est fixé par `Ticket::factory(8)`.

## Exercice 2

**Question 2.** La réponse est 404 Not Found. C'est Laravel qui a cherché le ticket, grâce à la liaison automatique des modèles (route model binding) : le paramètre `{ticket}` de la route correspond à `Ticket $ticket` dans `show(Ticket $ticket)`. Laravel cherche le ticket dont l'id est 999. Il n'existe pas, donc Laravel renvoie 404 sans exécuter la méthode `show`.

## Exercice 3

**Question 3.** On obtient une erreur 404. Laravel examine les routes de haut en bas et prend la première qui correspond. `/tickets/{ticket}` était placée avant `/tickets/create` et accepte n'importe quelle valeur, donc aussi `create`. Laravel a cherché un ticket ayant l'identifiant `create`, ne l'a pas trouvé, et a répondu 404. La route `create` n'a jamais été atteinte.

## Exercice 4

**Question 4.** Sans jeton CSRF, l'erreur est 419 Page Expired. Le jeton protège contre les attaques CSRF (Cross-Site Request Forgery) : un site malveillant fait envoyer une requête à notre application par le navigateur de la victime, avec sa session. Ce site ne connaît pas le jeton, donc sa requête est refusée.

Remarque : avec la version installée (Laravel 13.39), le formulaire envoyé sans `@csrf` depuis le navigateur a quand même été accepté. Laravel accepte aussi une requête qui porte l'en-tête `Sec-Fetch-Site: same-origin`, ajouté par le navigateur quand elle vient du même site. L'erreur 419 a été obtenue avec `curl`, sans jeton et sans cet en-tête :

| Requête sans jeton | Réponse |
| --- | --- |
| sans en-tête `Sec-Fetch-Site` | 419 |
| `Sec-Fetch-Site: cross-site` (autre site) | 419 |
| `Sec-Fetch-Site: same-origin` (même site) | 302, ticket créé |

## Exercice 5

| Essai | Messages affichés |
| --- | --- |
| 1. Formulaire vide | `The name field is required.` et `The topic field is required.` |
| 2. Nom rempli, sujet vide | `The topic field is required.` |
| 3. Sujet remplacé par `Cooking` | `The selected topic is invalid.` |

**Question 5.** Le nom tapé reste dans le champ. C'est `value="{{ old('name') }}"` dans `create.blade.php` qui en est responsable : quand la validation échoue, Laravel garde les valeurs envoyées dans la session et `old('name')` les réaffiche.

**Question 6.** Le formulaire est affiché dans le navigateur, donc l'utilisateur peut le modifier avec les outils de développement, ou envoyer une requête sans passer par le formulaire (avec `curl` par exemple). Seul le serveur est sous notre contrôle. Ici, `Rule::in(Ticket::TOPICS)` refuse `Cooking`, et aucun ticket n'est créé.

## Exercice 6

**Question 7.** Le formulaire de suppression contient deux champs cachés :

- `_token`, ajouté par `@csrf` : le jeton secret qui prouve que la requête vient bien de notre application.
- `_method`, avec la valeur `DELETE`, ajouté par `@method('DELETE')` : un formulaire HTML ne sait envoyer que GET ou POST. Le navigateur envoie donc un POST, et Laravel lit `_method` pour le traiter comme une requête DELETE et trouver la route `tickets.destroy`.
