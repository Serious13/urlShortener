# Bevor index.php ausgefürt wird, füge bitte File "shortenedUrl.json"  hinzu
* Wie stellst du sicher, dass nur gültige URLs verarbeitet werden?
  * Weil es geprüft wird, dass request body nicht leer ist
  * Weil url contains domain url für Max Energy
* Wie gehst du mit möglichen Code-Kollisionen um?
  * Wenn neue URL abgespeichert wird, dann wird geprüft, ob URL in existierende JSON schon liegt und nur dann abgelegt wird, wenn URL ganz neu ist
* Was würdest du verbessern, wenn du mehr Zeit hättest?
  * URL Prüfung, ich würde mehr auf URL Prüfung konzentrieren 
* Wie kann man das System skalieren?
  * in den man JSON in Datenbank speichert und Indexierung von Daten durchführt