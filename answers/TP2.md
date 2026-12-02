Q1: Non, les noms changent car "fake()" -> fake data 

Q2: 404 Not Found, "public show(Ticket $ticket)".

Q3: 404 car la route "{ticket}" est lue en premier et Laravel croit que "create" est l'id d'un ticket.

Q4: L'erreur est 419 , et le jeton protège contre les attaques CSRF, quand un autre site envoie un formulaire à notre place.

Q5: Le nom reste dans le champ grâce à "old('name')".

Q6: Il faut valider côté serveur car l'utilisateur peut modifier le formulaire dans son navigateur.

Q7: Il y a "_token", qui protège contre les attaques CSRF, et "_method", qui dit à Laravel que c'est une suppression (DELETE).

Q8: Les deux résultats sont identiques, et "Route::resource" marche car nos méthodes ont déjà les noms attendus par Laravel ("index", "create", "store", "show", "destroy").
