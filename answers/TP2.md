# TP2

Q1: Non, les noms changent car `fake()` choisit des noms au hasard à chaque fois.

Q2: On obtient 404 Not Found, et c'est Laravel qui cherche le ticket grâce à `show(Ticket $ticket)`.

Q3: On obtient 404 car la route `{ticket}` est lue en premier et Laravel croit que `create` est l'id d'un ticket.

Q4: L'erreur est 419 (vue avec `curl`, car dans le navigateur Laravel 13 accepte quand même le formulaire), et le jeton protège contre les attaques CSRF, quand un autre site envoie un formulaire à notre place.

Exercice 5, messages affichés :

1. Formulaire vide : `The name field is required.` et `The topic field is required.`
2. Nom sans sujet : `The topic field is required.`
3. Sujet `Cooking` : `The selected topic is invalid.`

Q5: Le nom reste dans le champ grâce à `old('name')`.

Q6: Il faut valider côté serveur car l'utilisateur peut modifier le formulaire dans son navigateur.

Q7: Il y a `_token`, qui protège contre les attaques CSRF, et `_method`, qui dit à Laravel que c'est une suppression (DELETE).

Exercice 7, résultat de `php artisan route:list --path=tickets` :

```text
  GET|HEAD   tickets ...................................... tickets.index › TicketController@index
  POST       tickets ...................................... tickets.store › TicketController@store
  GET|HEAD   tickets/create ............................. tickets.create › TicketController@create
  GET|HEAD   tickets/{ticket} ............................... tickets.show › TicketController@show
  DELETE     tickets/{ticket} ......................... tickets.destroy › TicketController@destroy
                                                                                Showing [5] routes
```

Q8: Les deux résultats sont identiques, et `Route::resource` marche car nos méthodes ont déjà les noms attendus par Laravel (`index`, `create`, `store`, `show`, `destroy`).

## Questions de fin de TP

1. Parce que la route `{ticket}` était avant, donc Laravel cherchait un ticket avec l'id `create`.
2. `@csrf` protège contre les formulaires envoyés par un autre site, et sans lui on obtient l'erreur 419.
3. Parce que l'utilisateur peut changer les choix du formulaire, mais pas le code du serveur.
