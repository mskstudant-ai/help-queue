Q1: On obtient "The selected status is invalid." car "sleeping" n'est pas dans la liste STATUSES.

Q2: Le scope produit cette requête, qui prend les tickets en attente triés par id : select * from "tickets" where "status" = ? order by "id" asc
