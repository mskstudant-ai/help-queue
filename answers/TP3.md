Q1: On obtient "The selected status is invalid." car "sleeping" n'est pas dans la liste STATUSES.

Q2: Le scope produit cette requête, qui prend les tickets en attente triés par id : select * from "tickets" where "status" = ? order by "id" asc

Q3: Il y a 6 personnes devant moi, et c'est correct car mon ticket est le 7e dans la section Waiting.
