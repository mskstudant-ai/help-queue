Q1: On obtient "The selected status is invalid." car "sleeping" n'est pas dans la liste STATUSES.

Q2: Le scope produit cette requête, qui prend les tickets en attente triés par id : select * from "tickets" where "status" = ? order by "id" asc

Q3: Il y a 6 personnes devant moi, et c'est correct car mon ticket est le 7e dans la section Waiting.

Q4: Les badges affichent du JSON (id, name, created_at, updated_at) car "$ticket->topic" n'est plus un texte mais un objet Topic.

Q5: On obtient "The selected topic id is invalid." ("topic" au lieu de "topic id" après le bonus) à cause de la règle "exists:topics,id", car le sujet 99 n'existe pas dans la table topics.

Q6: Le sujet Blade compte 3 tickets (ce nombre change si on relance le seeder, car les sujets sont choisis au hasard).

Q7: La liste contient 8 éléments, l'objet topic contient id, name, created_at et updated_at, et une application mobile pourrait utiliser ces données.

Q8: (à compléter après avoir testé le projet de mon voisin)

Questions de fin de TP :

1. "Ticket::waiting()" donne les tickets en attente triés par id, et avec un scope on écrit la condition une seule fois au lieu de la répéter partout.

2. La colonne "topic_id" est dans la table tickets, car un ticket a un seul sujet alors qu'un sujet a plusieurs tickets.

3. Une application mobile ou un script pourrait utiliser "/queue.json".
