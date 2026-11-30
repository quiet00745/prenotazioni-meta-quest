# CLAUDE.md

## Regola dei prompt (obbligatoria)

Ogni volta che l'utente scrive un prompt, prima di fare qualsiasi altra cosa, aggiungilo in fondo a prompt.md con: data e ora (AAAA-MM-GG HH:MM, fuso Europe/Rome), lo strumento usato (Claude Code) e il testo copiato parola per parola, senza correggerlo, riassumerlo o tradurlo. Ordine cronologico. I prompt già registrati non si modificano mai.

- Anche i prompt per configurare l'ambiente vanno registrati.
- I prompt dati fuori da Claude Code (per esempio su claude.ai) li aggiungono a mano Vasile e Filippo, indicando lo strumento.
- Questo file (CLAUDE.md) deve SEMPRE restare nel repository: non aggiungerlo mai al .gitignore, nemmeno se Laravel Boost lo propone.

## Il progetto

"Quest": applicazione web per la scuola (corso 9dreams) che permette di:
- prenotare i 5 visori Meta Quest durante le pause delle lezioni;
- proporre nuove applicazioni da acquistare per i visori.

Autori: Vasile e Filippo (lavoro in coppia sullo stesso PC, in WSL).

Le esigenze NON vanno inventate: le raccolgono gli autori con interviste (compagni, docenti, prof) e Claude aiuta solo a trasformarle in requisiti.

## Tecnologie

- Obbligatorie: ultima versione di Laravel e ultima versione di Tailwind CSS.
- Database: **SQLite** (deciso dagli autori il 30/11).
- Ambiente di sviluppo: **WSL** (deciso dagli autori il 30/11). Ubuntu 26.04 su WSL 2 con PHP 8.5.4, Composer 2.9.5, Node 24.22.3 LTS (da NodeSource), npm 11.19.1, SQLite 3.46.1, git 2.53.0.
- Repository di lavoro: `~/prenotazioni-meta-quest` dentro Ubuntu (la vecchia copia in Windows non si usa più). Il push da WSL usa il Git Credential Manager di Windows (`credential.helper` globale in Ubuntu).
- Base del progetto: **starter kit Livewire** (deciso dagli autori il 30/11): Laravel 13.44.1, Livewire 4, Flux UI 2 (componenti grafici), Tailwind CSS 4.3.5, Vite+ per compilare gli asset. Login, registrazione e profilo sono già forniti dallo starter kit.
- Altre librerie: da decidere (Claude propone alternative con pro e contro, la scelta è degli autori).
- Dopo il clone servono: `composer install`, `cp .env.example .env`, `php artisan key:generate`, `touch database/database.sqlite`, `php artisan migrate`, `npm install`, `npm run build` (oppure `composer setup`).

## Calendario

- Lun 30/11: introduzione + 3 ore di lavoro
- Mar 1/12: 2 ore di lavoro (+ casa)
- Mer 2/12: consegna a inizio lezione (tag `v1.0`) e presentazione

Priorità: prima la prenotazione funzionante, poi le funzioni in più.

## Consegna (tutto nel tag v1.0)

App funzionante, ANALISI.md, CLAUDE.md, prompt.md, README.md (installazione e avvio), seeder con utenti e prenotazioni di esempio, slide.pdf.

## Regole di lavoro per Claude

- Rispondere in italiano, in modo chiaro.
- Lavorare per passi piccoli: fermarsi alla fine di ogni passo e aspettare l'ok.
- Prima di scelte importanti (struttura del database, ruoli, regole di prenotazione) proporre opzioni e lasciare decidere agli autori.
- In caso di errore: mostrare il messaggio e spiegare la causa prima di correggere.
- Dopo ogni funzione: spiegare come provarla nel browser.
- Spiegare il codice scritto, in modo che entrambi gli autori sappiano rispondere alle domande.
- Git: Claude fa un commit ogni volta che completa un passo (deciso dagli autori il 30/11), con messaggi chiari e specifici in italiano (mai "modifiche"), e spiega il perché del commit. Autore dei commit: Vasile Negru (config locale del repository); in fondo a ogni messaggio aggiungere `Co-authored-by: Filippo Marcon <f.marcon@donboscosandona.it>`. Un branch per funzionalità (branch e merge li decidono gli autori). Mai caricare `.env` o `vendor`.
- Per disegnare le pagine usare il plugin frontend-design. Grafica curata, coerente e comoda anche su tablet e telefono.
