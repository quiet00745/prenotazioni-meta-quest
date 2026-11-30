# Analisi delle esigenze — Quest

## 1. Fonti

| # | Fonte | Ruolo | Come | Data | Esito |
|---|---|---|---|---|---|
| F1 | Vasile Negru | allievo, utilizzatore dei visori | esperienza diretta | 30/11 | esigenze raccolte |
| F2 | Filippo Marcon | allievo, utilizzatore dei visori | esperienza diretta | 30/11 | esigenze raccolte |
| F3 | Compagni di classe | utilizzatori | richiesta di intervista | 30/11 | nessuna risposta |
| F4 | Docenti / prof | committente, gestore dei visori | richiesta di intervista | 30/11 | nessuna risposta |

> Da completare: indicare per ogni esigenza chi l'ha espressa (F1, F2…) e aggiungere eventuali nuove fonti.

## 2. Esigenze emerse

| ID | Esigenza | Fonte |
|---|---|---|
| E1 | L'app deve avere un aspetto futuristico, in stile Apple (pulito, elegante) | F1, F2 |
| E2 | Si accede con l'account scolastico | F1, F2 |
| E3 | Possono accedere solo gli allievi della 4B e dell'IFTS | F1, F2 |
| E4 | L'app deve essere semplice e intuitiva | F1, F2 |
| E5 | Gli orari devono poter essere modificati facilmente, perché cambiano ogni trimestre (3 trimestri) | F1, F2 |

## 3. Decisioni prese dagli autori

| Tema | Decisione | Alternative scartate |
|---|---|---|
| Login | "Accedi con Google" con l'account @donboscosandona.it | email + password limitata al dominio; Microsoft |
| Accesso solo 4B e IFTS | elenco di email autorizzate, ognuna con la sua classe, gestito dall'admin | codice classe; approvazione dell'admin |
| Orari | l'admin crea i trimestri e, per ognuno, le pause di 4B e IFTS; si prenota un visore per una pausa | pause uguali per tutti; fasce orarie libere |

## 4. Requisiti

Priorità: **M** = indispensabile (deve funzionare alla demo), **S** = importante, **C** = se resta tempo.

| ID | Requisito | Esigenza | Priorità | Dove si trova nell'app |
|---|---|---|---|---|
| R1 | La pagina di accesso offre il pulsante "Accedi con Google" | E2 | M | da fare |
| R2 | Dopo il login Google l'app accetta solo email presenti nell'elenco delle email autorizzate; le altre vedono un messaggio di accesso negato | E3 | M | da fare |
| R3 | Ogni email autorizzata è associata alla sua classe (4B o IFTS) | E3, E5 | M | da fare |
| R4 | L'admin può aggiungere, modificare e togliere email autorizzate | E3 | S | da fare |
| R5 | L'admin può creare i trimestri (nome, data di inizio, data di fine) | E5 | M | da fare |
| R6 | Per ogni trimestre l'admin definisce le pause di ciascuna classe (giorno della settimana, ora di inizio, ora di fine) | E5 | M | da fare |
| R7 | L'admin può modificare le pause da una pagina semplice, senza toccare il codice | E5, E4 | M | da fare |
| R8 | L'allievo vede le pause della propria classe nel trimestre in corso e i visori liberi per ciascuna | E4, E5 | M | da fare |
| R9 | L'allievo prenota un visore per una pausa in pochi tocchi | E4 | M | da fare |
| R10 | Grafica in stile futuristico/Apple, coerente (colori, caratteri, spaziature) e comoda su telefono e tablet | E1, E4 | M | da fare |

> Mancano ancora le esigenze su: regole di prenotazione (quante prenotazioni a testa, annullamento, visori non disponibili) e proposte di nuove applicazioni.
