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

## Exercice 7

Résultat de `php artisan route:list --path=tickets` avec les cinq routes séparées :

```text
  GET|HEAD   tickets ...................................... tickets.index › TicketController@index
  POST       tickets ...................................... tickets.store › TicketController@store
  GET|HEAD   tickets/create ............................. tickets.create › TicketController@create
  GET|HEAD   tickets/{ticket} ............................... tickets.show › TicketController@show
  DELETE     tickets/{ticket} ......................... tickets.destroy › TicketController@destroy
                                                                                Showing [5] routes
```

Résultat avec `Route::resource` :

```text
  GET|HEAD   tickets ...................................... tickets.index › TicketController@index
  POST       tickets ...................................... tickets.store › TicketController@store
  GET|HEAD   tickets/create ............................. tickets.create › TicketController@create
  GET|HEAD   tickets/{ticket} ............................... tickets.show › TicketController@show
  DELETE     tickets/{ticket} ......................... tickets.destroy › TicketController@destroy
                                                                                Showing [5] routes
```

**Question 8.** Les deux listes sont identiques : mêmes méthodes HTTP, mêmes adresses, mêmes noms et mêmes méthodes du contrôleur. Seul le fichier `routes/web.php` a changé : une seule instruction remplace les cinq routes.

`Route::resource` fonctionne sans autre modification parce que le contrôleur suit déjà les conventions de Laravel : les méthodes s'appellent `index`, `create`, `store`, `show` et `destroy`, et le paramètre `$ticket` correspond à `{ticket}`, que Laravel déduit de `tickets`. Les noms de routes (`tickets.index`, etc.) sont aussi ceux que nous utilisions dans les vues. De plus, `Route::resource` place `create` avant `{ticket}`, ce qui évite le problème de la question 3.

## Bonus

`/tickets?topic=Git` n'affiche que les tickets du sujet Git. Dans la méthode `index`, `$request->query('topic')` lit la valeur dans l'adresse, puis `where('topic', $topic)` filtre la requête si un sujet est donné. Dans la vue, une boucle sur `Ticket::TOPICS` crée un lien par sujet, et le lien `All` réaffiche toute la file.

## Questions de fin de TP

1. `/tickets/create` répondait 404 parce que la route `/tickets/{ticket}` était placée avant. Laravel prenait `create` pour l'identifiant d'un ticket, ne le trouvait pas et répondait 404.
2. `@csrf` protège contre les attaques CSRF, où un autre site envoie une requête à notre application avec la session de l'utilisateur. Sans jeton valide, l'erreur est 419 Page Expired (voir la remarque de la question 4 pour Laravel 13).
3. Le formulaire limite seulement ce que le navigateur affiche. L'utilisateur peut modifier la page ou envoyer directement une requête, donc seul le serveur peut garantir que les données enregistrées sont correctes.
