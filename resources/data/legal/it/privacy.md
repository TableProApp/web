---
title: Informativa sulla privacy
description: Dati raccolti da TablePro, finalità, destinatari, conservazione, scelte e diritti.
updatedAt: "2027-01-01"
---

Questa informativa copre TablePro per Mac, Windows, Linux, iPhone e iPad; tablepro.app; docs.tablepro.app; e servizi di account, acquisto, assistenza e newsletter. L'[inventario tecnico](https://docs.tablepro.app/account/privacy) elenca campi, destinazioni e controlli. Il codice è nel [repository pubblico]({github}). L'account TablePro è anche l'account di OSMates, quindi questa informativa copre ciò che OSMates gli invia e gli acquisti di OSMates. L'[informativa privacy di OSMates](https://osmates.com/privacy) copre la sua app e il suo sito.

## In breve {#summary}

Query e risultati ordinari viaggiano tra dispositivo e database. I dati di utilizzo non contengono SQL, righe o credenziali. I contenuti che scegli di sincronizzare con TablePro Sync o pubblicare in Team Library sono diversi: sono conservati sul nostro server, o su quello della tua organizzazione se ne usi uno. I contenuti di TablePro Sync vi arrivano cifrati end-to-end e non possiamo leggerli; vediamo comunque i metadati, come quanti elementi di ogni tipo sincronizzi, le loro dimensioni approssimative e quando cambiano. I contenuti di Team Library restano leggibili per noi, tranne le password, che vi arrivano cifrate end-to-end. Anche i [link condivisi](#shared-links) sono conservati sul nostro server: possiamo leggerli, e chiunque abbia il link può aprirli, con la password se ne imposti una. I contenuti inviati all'assistenza o condivisi con IA e strumenti esterni raggiungono quei destinatari.

Su Mac, Windows e Linux i dati di utilizzo sono attivi per impostazione iniziale, con un interruttore. Le versioni Windows fino alla 0.1.1 non ne inviano. L'app iPhone e iPad distribuita invia rapporti solo dopo il consenso. L'analisi diretta può collegarsi ad account e acquisti. Disattivarla non ferma richieste dell'account o analisi del server.

Il sito misura visite e carica Crisp su ogni pagina. I cookie Google Analytics richiedono la tua scelta. Le newsletter misurano aperture e clic. Eliminare l'account lascia alcuni dati, anche presso PostHog e Crisp. Leggi [conservazione](#retention) e [diritti](#rights). Il [titolare](#controller) gestisce richieste anche senza account.

Un account TablePro serve TablePro e OSMates. I dati account dei due prodotti stanno in un unico database, gli eventi del server indicano il loro prodotto, ed esportazione ed eliminazione coprono entrambi. Vedi [un account per entrambi i prodotti](#osmates).

<span id="contact"></span>

## Titolare {#controller}

{publisherName}, sviluppatore indipendente in {publisherCountry}, è titolare dei dati personali descritti. Contatto: [{email}](mailto:{email}). Non abbiamo un responsabile della protezione dei dati. Per i gruppi siamo titolari dei dati di account, inviti e servizio. Trattiamo i contenuti Team Library su istruzione del gruppo, che decide cosa pubblicare e chi accede. {publisherName} sviluppa anche OSMates ed è titolare dei dati di OSMates nell'account TablePro. Per i rapporti dei Mac di un gruppo OSMates, il gruppo è titolare e noi siamo il suo responsabile del trattamento, come descrive [Rapporti dei Mac a un gruppo OSMates](#osmates-team-macs).

<span id="lawful-basis"></span>

## Dati e finalità {#data-use}

Per SEE e Regno Unito indichiamo la base giuridica per ogni finalità: contratto (articolo 6(1)(b)), legittimo interesse (6(1)(f)), consenso (6(1)(a)) o obbligo legale (6(1)(c)). Non prendiamo decisioni automatizzate con effetti giuridici o analogamente significativi.

<span id="mac-account"></span>

### Account e dispositivi {#account}

L'uso locale gratuito non richiede account. I servizi account richiedono l'e-mail. Conserviamo nome, lingua, metodi di accesso, licenze, ordini, dispositivi, ruoli e posti nei gruppi. Registrare Mac/Windows/Linux invia ID macchina, nome dispositivo, piattaforma e versioni app/sistema. Il nome può contenere il tuo. Questo flusso è distinto dall'utilizzo. Scopo e base sono fornire account e piano tramite contratto.

L'accesso usa link e codici e-mail, passkey, Apple, GitHub o Google. I record passkey includono chiave pubblica, nome, stato di sincronizzazione e date d'uso. I fornitori di identità danno ID ed e-mail verificata; Apple può dare il nome. Il token Apple è cifrato e revocato quando scolleghi Apple o elimini l'account. Le modifiche sono registrate con IP e user agent. Il legittimo interesse è proteggere account e indagare abusi.

Nel [portale]({account}) modifichi profilo e accesso, gestisci dispositivi, esporti JSON ed elimini l'account. Non puoi eliminarlo se possiedi un gruppo con altri membri. Esportazione ed eliminazione coprono TablePro e OSMates: l'esportazione indica il prodotto di ogni licenza, dispositivo e posto, e prima dell'eliminazione il portale indica ogni prodotto dell'account. L'eliminazione annulla ogni abbonamento attivo di entrambi i prodotti, senza rimborso. La [conservazione](#retention) spiega cosa resta.

### Un account per TablePro e OSMates {#osmates}

L'account TablePro è un unico account per TablePro e OSMates, sullo stesso server. I dati account dei due prodotti stanno in un unico database. Profilo, metodi di accesso e appartenenza ai gruppi valgono per entrambi; licenze, ordini, dispositivi e posti appartengono ciascuno a un prodotto, e un posto in un prodotto non lo è nell'altro. Team Library, Pro per studenti e docenti e la newsletter sono solo di TablePro.

Accedere in OSMates registra il Mac come descritto in [account](#account), con un identificativo derivato dal suo UUID hardware, mai l'UUID stesso. Il Mac riceve poi le sue licenze OSMates come diritto firmato. Un Mac senza internet si attiva con un file di attivazione creato per il suo identificativo, che contiene il tuo ID account e le sue licenze; conserviamo una registrazione di ogni file. AWS KMS firma diritti e file di attivazione di OSMates e ne riceve quindi il contenuto.

Gli account del precedente servizio account di OSMates, su account.osmates.com, passano all'account TablePro secondo queste regole. Un account la cui e-mail coincide con quella di un account TablePro viene unito a esso se entrambi gli indirizzi sono verificati. Un account senza corrispondenza passa come account a sé. Se coincide solo un indirizzo non verificato o un accesso collegato, uniamo a mano l'account a quell'account o lo lasciamo indietro; un account lasciato indietro viene cancellato con il precedente database. Conserviamo il precedente ID account collegato all'account per trovarlo in assistenza, anche da file di attivazione emessi prima del passaggio. Le passkey create per osmates.com non passano; creane di nuove nel portale. Trasferimento e unione degli account si basano sul nostro legittimo interesse a mantenere un solo account per persona, con le sue licenze e i suoi dispositivi; puoi opporti con i tuoi [diritti](#rights).

### Rapporti dei Mac a un gruppo OSMates {#osmates-team-macs}

Proprietari e amministratori di un gruppo OSMates possono attivare rapporti giornalieri dai Mac del gruppo. Un Mac invia rapporti solo se esegue l'app ufficiale OSMates con un account che ha un posto nel gruppo, il profilo di configurazione dell'organizzazione nomina il gruppo su quel Mac e un proprietario o amministratore ha approvato quel Mac nella pagina Macs del gruppo nel portale. Fino ad allora il Mac chiede soltanto, e il gruppo vede il nome del dispositivo e il nome o l'e-mail del suo membro.

Un rapporto contiene versione, canale ed edizione dell'app; modello, versione di macOS, memoria e spazio libero del Mac, e se la sua chiave di accesso è nella Secure Enclave; ogni impostazione gestita in vigore, per nome con un hash SHA-256 del valore; giorno ed esito dell'ultima esportazione giornaliera dell'audit; il numero di macchine temporanee; e, per un massimo di 256 altre macchine, un ID opaco, sistema e versione, l'origine, le impostazioni di rete, condivisione cartelle, appunti e sandbox, e processori, memoria e dimensione del disco. Non contiene nomi delle macchine, nome del dispositivo, percorsi di file, contenuti interni a una macchina né dati d'uso. [L'elenco di OSMates](https://osmates.com/privacy/macs) indica ogni campo.

Per questi rapporti il gruppo decide cosa raccogliere e perché, quindi è titolare e noi siamo il suo responsabile del trattamento. Li conserviamo sul nostro server OVH, li mostriamo a proprietari e amministratori del gruppo su sua istruzione e non li usiamo per altro. Non arrivano mai a PostHog o Crisp, non vengono mai inviati per e-mail e restano fuori dall'esportazione dell'account, perché sono dati del gruppo. Gli eventi di audit del gruppo registrano quando un Mac ha chiesto, è stato approvato o è uscito, senza alcun rapporto. [Conservazione](#retention) indica quando i rapporti vengono cancellati.

### Acquisti {#purchases}

{merchant} (Polar Software, Inc.) è merchant of record e rivenditore. Raccoglie nome, e-mail, indirizzo di fatturazione e dati di pagamento secondo le proprie condizioni. Gestisce pagamento, imposte, ricevute e controversie. Non riceviamo dati completi della carta. {merchant} vende TablePro e OSMates. Tiene un record cliente per account, e uno per gruppo, per entrambi i prodotti, e il suo portale clienti mostra gli ordini di entrambi.

Inviamo acquisto, lingua, provenienza della visita e IP per pagamento, imposte e valuta. Riceviamo dati dell'acquirente/fatturazione, importi, ID ordine/abbonamento, rinnovi, cancellazioni e rimborsi. Gli ordini conservano e-mail, paese, importi e attribuzione. Un acquisto ospite crea se necessario un account non verificato per quell'e-mail. Motivi e commenti di cancellazione vanno a {merchant} e restano con l'abbonamento. Il trattamento esegue il contratto; dati fiscali e contabili soddisfano obblighi legali. Senza i dati richiesti il pagamento non termina. Gestisci fatturazione nel [portale {merchant}]({portal}); vedi [condizioni](/it/terms) e [rimborsi](/it/refund-policy). Gli acquisti OSMates richiedono un account autenticato; vi si applicano le [condizioni](https://osmates.com/terms) e la [politica di rimborso](https://osmates.com/refund) di OSMates.

### Pro per studenti e docenti {#education}

Quando richiedi Pro per studenti e docenti, ti chiediamo la fascia d'età (meno di 13, da 13 a 15, da 16 a 17, oppure 18 o più) e, sotto i 18 anni, se un genitore o tutore è d'accordo. Conserviamo la fascia e quella risposta, mai una data di nascita, e rifiutiamo chiunque abbia meno di 13 anni. Confrontiamo l'e-mail del tuo account con un elenco pubblico di domini di istituti di istruzione, inviamo a quell'indirizzo un codice di conferma e registriamo sulla Licenza il dominio dell'istituto che ha dato diritto. PostHog riceve quel dominio, mai il tuo indirizzo.

Se il tuo indirizzo non può essere verificato così, puoi inviare un documento del tuo istituto dai 16 anni in su. Conserviamo il tuo ruolo (studente o docente), il nome completo, nome e sito web del tuo istituto, il numero di matricola solo come hash con chiave non reversibile, il documento o un link alla tua pagina docente, il paese che Cloudflare indica per la richiesta, e l'ora e la versione del testo del tuo consenso. Li usiamo per decidere, su tua richiesta, se hai diritto prima di darti la Licenza; la base sono misure precontrattuali adottate su tua richiesta (articolo 6(1)(b)), e dai anche il tuo consenso nel modulo. Confrontiamo l'impronta di un documento e l'hash di un numero di matricola con le richieste di altri account per prevenire abusi.

Il file attende in un bucket Cloudflare R2 dedicato, senza backup, fino alla decisione, ed è eliminato quando decidiamo o dopo 14 giorni se nessuno l'ha esaminato. Non entra mai nel nostro database, nei log, nelle e-mail o nei backup. Non inviare carta d'identità, passaporto o carta bancaria; se ci arriva un documento del genere, lo rifiutiamo e lo eliminiamo subito. La [conservazione](#retention) copre il record della decisione.

### Gruppi e contenuti condivisi {#library}

Chi invita fornisce e-mail, ruolo e posto. Proprietari e amministratori vedono nomi/e-mail, inviti e modifiche al gruppo, indirizzi invitati compresi, ma non IP o browser del registro. I membri vedono gruppo, piano, posti e proprio ruolo. Usiamo questi dati per il servizio contrattuale.

Su Mac e Windows, pubblicare in Team Library invia impostazioni di connessione e query salvate al server per membri autorizzati. Include host, porta, database, utente, SSH/SSL, comandi iniziali, Tunnel Command e IA. Le query includono nomi, SQL, parole chiave e cartelle. Possiamo leggere questi dati. Password della connessione, password SSH e segreto TOTP viaggiano cifrati end-to-end con la chiave del gruppo, che raggiunge un membro quando un proprietario o amministratore lo conferma; li conserviamo come testo cifrato. Partono solo mentre il gruppo sincronizza le password, e disattivare questa opzione rimuove dal nostro server le password memorizzate del gruppo. Le passphrase delle chiavi restano sul tuo computer. Segreti scritti in SQL o altro testo libero non vengono rimossi e restano leggibili. La libreria mostra l'ultimo autore. I membri vedono anche quando sono cambiate le chiavi di un altro membro e chi ha confermato chi. Lasciare il gruppo non cancella i contenuti. Vedi [tempi di eliminazione](#retention). Team Catalog scrive invece nella cartella condivisa scelta.

### Link condivisi {#shared-links}

Un link condiviso mette una query o un risultato sul nostro server. Chiunque abbia il link, e la sua password se ne imposti una, può aprirlo senza account. Conserviamo titolo, nota, tipo di database, SQL e la data di fine che scegli, e le righe e i nomi delle colonne di un risultato. L'SQL è conservato anche quando **Hide SQL** è attivo. Le colonne vengono rimosse o mascherate sul tuo computer: i valori di una colonna rimossa non ci arrivano mai, e quelli di una colonna mascherata solo come li lascia la maschera. Il contenuto di un link non è cifrato end-to-end e possiamo leggerlo. Conserviamo la password come hash.

Contiamo quante volte un link viene aperto e conserviamo l'ora dell'ultima visualizzazione, senza una traccia per visitatore. I registri del server annotano comunque indirizzo IP, user agent e pagina di ogni richiesta, come sui nostri [siti](#website). Scopo e base sono fornire il link che crei, tramite contratto.

**Report this link** ci invia il tuo motivo, con dettagli e un'e-mail di contatto se li fornisci. Li conserviamo per esaminare il link, con un hash con chiave del tuo indirizzo IP al posto dell'indirizzo. Il modulo carica Cloudflare Turnstile. Il nostro legittimo interesse è prevenire gli abusi. Vedi [tempi di eliminazione](#retention).

### TablePro Sync {#sync}

TablePro Sync è disattivato finché non lo scegli nell'app Mac o Windows e richiede Pro, un posto Team o un posto sul server della tua organizzazione. Invia ciò che sincronizzi al nostro server, o al server della tua organizzazione se vi hai effettuato l'accesso. Quell'organizzazione gestisce il proprio server e decide per quanto tempo vi restano i dati; questa sezione copre il nostro.

Sincronizza connessioni, gruppi e tag, progetti, profili SSH e di credenziali, query salvate e le loro cartelle, preferiti, cartelle di tabelle, impostazioni e cronologia query. Le connessioni che segni come Local only restano sul dispositivo. Le password si sincronizzano salvo che tu lo disattivi: password di connessioni, SSH e profili di credenziali, passphrase delle chiavi e segreti TOTP.

Tutto ciò che TablePro Sync sincronizza è cifrato end-to-end sul tuo dispositivo, con chiavi che i tuoi dispositivi approvati conservano e che la tua chiave di recupero ripristina: connessioni con host, nomi utente e percorsi di file, profili, query salvate con il loro SQL, impostazioni, preferiti, password e altri segreti, e cronologia query. Lo conserviamo come testo cifrato con identificativi che non nominano nulla, e non possiamo leggerlo. Le versioni beta precedenti a 0.89.0-beta.6 inviavano questi elementi, tranne password e cronologia, in forma leggibile; abbiamo eliminato quelle copie dal nostro server, e i [backup](#retention) possono ancora conservarle. Per far funzionare il servizio vediamo comunque quanto segue. Chi e quando: il tuo account, i gruppi e i ruoli; i tuoi dispositivi con nome, piattaforma e versione dell'app; l'ora e l'indirizzo IP di ogni sincronizzazione; le richieste di approvazione dei dispositivi con piattaforma e ora, e i ripristini delle chiavi in attesa e il loro annullamento; un'impronta di chiave che lega ogni richiesta a un dispositivo; e quale account e quale dispositivo hanno modificato per ultimi ogni record. Chiavi: le tue chiavi pubbliche e quando cambiano, ad esempio quando rimuovi un dispositivo, recuperi l'account, sostituisci la chiave di recupero o reimposti le chiavi; quali dispositivi mantiene ogni versione delle tue chiavi; e in un gruppo, chi ha confermato chi e quando, e chi ha sostituito ogni chiave del gruppo. La forma dei tuoi dati: il tipo di ogni elemento, quindi quanti elementi di ogni tipo hai e quando ciascuno è cambiato; quali elementi contengono quali tipi di segreto, ad esempio quali connessioni hanno una password, e a quale elemento appartiene ogni segreto; la versione della chiave e la dimensione approssimativa di ogni elemento, segreto e voce di cronologia; e quante voci di cronologia hai, le loro dimensioni e quando sono state inviate. Gli identificativi delle voci di cronologia sono casuali e inviati a gruppi, quindi non rivelano quando hai eseguito una query. Una sessione con accesso effettuato ma non ancora approvata può leggere gli stessi dati delle chiavi. I log del server registrano indirizzo IP e user agent di ogni richiesta, e le azioni chiave, come approvare un dispositivo o reimpostare le chiavi, sono registrate con questi dati negli eventi di audit del tuo account.

Scopo e base sono fornire il servizio di sincronizzazione che scegli, tramite contratto. I dati sincronizzati restano finché non li elimini, reimposti le chiavi o elimini l'account, anche dopo la fine del piano; vedi [conservazione](#retention). L'esportazione dell'account nel portale non include i dati sincronizzati; li conservano i tuoi dispositivi.

### Analisi d'uso e servizio {#analytics}

Il legittimo interesse è capire l'uso, correggere problemi e misurare acquisti. Mac/Windows/Linux inviano quanto descritto in [App](#apps). Il server invia a PostHog eventi su accessi, acquisti, dispositivi e gruppi con ID account, senza nomi/e-mail. Gli ID collegano app e servizio. Gli eventi server coprono TablePro e OSMates: ogni evento su un prodotto lo indica, e un account che usa entrambi è una sola persona in PostHog. L'interruttore ferma eventi dell'app, non richieste necessarie o eventi server. Usa i [diritti](#rights) per opposizione o cancellazione.

### Newsletter ed e-mail {#newsletter}

Amazon SES invia codici, inviti, avvisi e newsletter. Le e-mail di accesso, account e licenza coprono TablePro e OSMates; le newsletter sono solo di TablePro. Le e-mail di servizio eseguono quanto richiesto. Nuove iscrizioni richiedono conferma e consenso. Conserviamo indirizzo, lingua, date di iscrizione/conferma, IP, user agent, pagina e versione del consenso.

Ogni newsletter misura aperture e clic di ogni destinatario con un'immagine e `links.news.tablepro.app`. Amazon SES riceve ora, link, IP e user agent e li passa al server per i conteggi. Bloccare immagini ferma la misura delle aperture, non dei clic. Link di disiscrizione e posta non sono tracciati. Non esiste un interruttore separato. Disiscriviti nella newsletter o con il controllo a un clic della posta; non segue conferma e-mail. Iscriversi di nuovo richiede conferma. Rimbalzi permanenti e segnalazioni spam fermano gli invii. Chiedi l'eliminazione via [contatto](#controller).

La vecchia lista ha trasferito tutti gli indirizzi non disiscritti, confermati o meno, compresi acquirenti, titolari e iscritti beta. Le disiscrizioni sono rimaste; rimbalzi e reclami sono entrati nella lista di soppressione. Vedi [conservazione](#retention).

### Assistenza {#support}

Messaggi, allegati e diagnostica raggiungono noi e il servizio scelto. Possono contenere dati o segreti che includi. Crisp riceve IP, browser e pagine viste quando la chat si carica su sito e portale. Conserva l'IP se inizi una conversazione. Forniamo lingua e, nel portale autenticato, e-mail e ID account. Nel portale, la chat indica anche il prodotto della pagina, TablePro o OSMates. Caricare la chat ovunque serve al legittimo interesse di assistenza. Le conversazioni iniziate si basano sul consenso.

## Le tue app {#apps}

| App e versione | Dati d'uso | Controllo |
| --- | --- | --- |
| Mac 0.86.0, da 0.86.0-beta.1 | Diretti a PostHog; attivi | Settings > General > Privacy |
| Windows fino a 0.1.1 | Nessuno inviato dall'app | Non serve |
| Windows dopo 0.1.1 | Direttamente a PostHog; attivi per impostazione iniziale | Settings > General > Privacy |
| Linux da 0.1.0-beta.1 | Diretti a PostHog; attivi | Preferences > General > Privacy |
| iPhone/iPad distribuiti | Rapporto tramite server; spento fino al consenso | Settings > Privacy |

<span id="mac-local"></span>

### Dati sul dispositivo {#local-data}

Registri locali e schede aperte restano sul dispositivo. Anche elenchi delle connessioni e cronologia query vi restano, a meno che tu non attivi [TablePro Sync](#sync), che li invia cifrati end-to-end, o scelga una funzione di condivisione. Il traffico database va ai tuoi server. Le password usano l'archivio credenziali della piattaforma; anche TablePro Sync e Team Library le inviano, cifrate end-to-end. Mac riferisce le chiavi SSH nella posizione su disco. L'analisi non include host, utenti, SQL, righe o credenziali. TablePro Sync, Team Library, [link condivisi](#shared-links), [integrazioni](#integrations) e assistenza hanno le eccezioni descritte.

### Mac {#mac-app}

L'analisi diretta e il comportamento account iniziano con 0.86.0, incluso 0.86.0-beta.1. Accedere registra il Mac e recupera il piano. Il token resta nel suo Keychain, senza sincronizzarsi su iCloud Keychain. Una chiave di licenza esistente viene scambiata per l'accesso e cancellata localmente.

#### Dati d'uso Mac {#mac-usage-report}

Attivi per impostazione iniziale, senza domanda prima del primo evento. Disattiva **Share usage data** in **Settings > General > Privacy**. Avviare con l'opzione spenta non avvia PostHog. Non partono rapporti automatici di crash; il relativo modulo è disattivato.

Gli eventi comprendono uso giornaliero con tipi/numero di connessioni aperte, primo tentativo, successo e prima query per tipo, blocchi di funzioni a pagamento e motivi, clic di upgrade, metodo di accesso/uscita e richieste d'acquisto licenza con risposte. PostHog aggiunge contesto di dispositivo, schermo, rete, sessione, app e sistema. Riceve IP e deduce posizione approssimativa. Prima dell'accesso usa ID installazione casuale senza profilo. Dopo usa ID account e profilo con versioni, architettura, lingua e posizione. Uscire crea un nuovo ID. Vedi [campi e destinazioni](https://docs.tablepro.app/account/usage-data).

#### Aggiornamenti e plugin {#mac-updates}

Feed e catalogo vengono da GitHub tramite updates.tablepro.app. Download e conteggi raggiungono GitHub. Le richieste portano IP e user agent. Disattiva **Automatically check for updates** in **Settings > General > Software Update** per fermare i controlli automatici. Il catalogo non ha interruttore. I [dettagli tecnici](https://docs.tablepro.app/account/usage-data#older-versions) includono il vecchio feed.

#### Vecchie versioni Mac {#mac-license}

Prima di 0.86.0 lo stesso interruttore attivo controlla un rapporto al server. Contiene ID macchina hash, dati app/sistema, tipi/numero connessioni, stato licenza e date del primo tentativo/successo. Gli aggiornamenti inviati sono scartati. Il server attuale inoltra a PostHog con paese Cloudflare, senza IP o chiave e senza profilo personale. L'ID può collegarsi ai dispositivi account. Non esiste più uno storico dedicato, ma job, log, backup e archivio possono conservare dati. Vedi [conservazione](#retention).

Le vecchie versioni contattano il servizio licenza dopo l'inserimento della chiave. Inviano chiave, ID, nome Mac e versioni. I dispositivi appartengono all'account; attivazione/disattivazione sono registrate con IP e user agent. L'[inventario](https://docs.tablepro.app/account/usage-data#older-versions) mantiene campi e tempi.

### Windows {#windows-app}

L'accesso registra il computer secondo [account](#account), con un identificatore derivato dall'ID macchina di Windows, mai l'ID stesso. Le password e il tuo accesso restano in Gestione credenziali di Windows. Dopo un arresto anomalo, l'app salva un rapporto sul tuo computer e propone di mostrarlo. Non lo invia mai.

Quando usi l'IA, l'app scarica un elenco di modelli di IA da updates.tablepro.app. La versione 0.1.0 chiede inoltre a quell'indirizzo un file di aggiornamento all'avvio e una volta al giorno. Queste richieste portano il tuo indirizzo IP.

L'app e i suoi aggiornamenti arrivano dal Microsoft Store, secondo l'[informativa sulla privacy di Microsoft](https://privacy.microsoft.com/privacystatement). Microsoft ci fornisce, come editore, rapporti sulle installazioni, con paese, fascia d'età e genere quando li ha, e il codice campagna del link che ha portato alla nostra pagina dello Store; sull'uso, come dispositivi attivi, sessioni e disinstallazioni; e sugli arresti anomali, con il modello del dispositivo e la build di Windows, e a volte una traccia dello stack o un file di diagnostica. Le impostazioni di privacy del tuo dispositivo possono limitare i dati sugli arresti anomali. Leggiamo questi rapporti per il nostro legittimo interesse a capire l'uso e correggere problemi. Microsoft decide per quanto tempo conservarli.

#### Dati di utilizzo Windows {#windows-usage-data}

Attivi per impostazione iniziale nelle versioni dopo la 0.1.1; le versioni fino alla 0.1.1 non ne inviano. Al primo avvio di una versione che li invia, una barra lo segnala finché non la chiudi. Disattiva **Share usage data** in **Settings > General > Privacy**. Anche la tua organizzazione può disattivarli.

Gli eventi vanno direttamente a PostHog EU. Comprendono uso giornaliero con tipi/numero di connessioni aperte, primo tentativo, successo e prima query per tipo, blocchi di funzioni a pagamento e motivi, clic di upgrade, metodo di accesso/uscita e richieste d'acquisto licenza con risposte. Portano un ID installazione o account e le versioni dell'app e di Windows. PostHog riceve IP e deduce posizione approssimativa. Prima dell'accesso usano un ID installazione casuale senza profilo. Dopo usano l'ID account e un profilo con versioni, architettura, lingua di visualizzazione e posizione, che collega uso e acquisti. Uscire crea un nuovo ID. Un account su un server aziendale non viene mai inviato. Nessun host, SQL, riga o credenziale. Vedi [campi e destinazioni](https://docs.tablepro.app/account/usage-data).

Disattivare ferma nuovi invii. Una richiesta in corso può finire. Non elimina eventi precedenti o ferma account e analisi server. Vedi [conservazione](#retention) e [diritti](#rights).

### iPhone e iPad {#ios-app}

L'app distribuita non invia rapporti prima di **Share Usage Data** al primo avvio o in **Settings > Privacy**. La base è il consenso. Il rapporto giornaliero passa dal server a PostHog senza IP, con paese Cloudflare e senza profilo. Contiene ID Apple hash, piattaforma, versioni, architettura, lingua, tipi/numero connessioni e date di primo tentativo, successo e prima query. Indica sempre nessuna licenza e non ha impostazioni aggiornamento. Non controlla account, licenze, aggiornamenti o plugin.

Database/SSH, iCloud facoltativo e accesso Microsoft Entra per SQL Server inviano a quei servizi. Password e chiavi incollate restano in Keychain; certificati e cronologia sul dispositivo. Connessioni entrano nell'indice Spotlight locale. Live Activity può mostrare SQL sulla schermata bloccata salvo Hide Query. Separatamente, Share With App Developers di Apple può inviarci crash e statistiche tramite App Store Connect. L'app non ha reporter crash o libreria analitica esterna. Vedi [iOS](https://docs.tablepro.app/ios/security).

### Linux {#linux-app}

Da 0.1.0-beta.1 l'accesso registra il dispositivo secondo [account](#account). I segreti usano il Portachiavi desktop. Gli aggiornamenti del gestore pacchetti seguono il distributore scelto. Nessun rapporto crash automatico.

#### Dati d'uso Linux {#linux-usage-data}

Attivi da 0.1.0-beta.1. Disattiva Share usage data in Preferences > General > Privacy. Diretti a PostHog EU: uso giornaliero con tipi/numero connessioni, primo tentativo/successo e query per tipo, accesso/uscita, clic upgrade, richieste licenza e risposte Buy. Portano ID installazione/account, versioni, architettura, lingua e metadati SDK. PostHog riceve IP e deduce posizione. Prima dell'accesso ID casuale senza profilo; dopo profilo che collega uso e acquisti. Uscire azzera l'ID. Nessun host, SQL, righe o credenziali. La registrazione dispositivo include separatamente l'hostname.

Disattivare ferma nuovi invii. Una richiesta in corso può finire. Non elimina eventi precedenti o ferma account e analisi server. Vedi [conservazione](#retention), [diritti](#rights) e [inventario](https://docs.tablepro.app/account/usage-data).

<span id="mac-third-parties"></span>

## Servizi scelti {#integrations}

Fornitori database, SSH e proxy ricevono direttamente il traffico richiesto. I servizi d'accesso ricevono autenticazione quando configurati. Apple Maps fornisce mappe; DuckDB estensioni delle query. Gli helper scaricati per connessioni e IA contattano i fornitori. Valgono le loro condizioni.

### iCloud e Handoff {#icloud}

iCloud Sync facoltativo conserva connessioni, gruppi, tag, impostazioni, query e profili SSH nel CloudKit privato. Su Mac sincronizza anche preferiti e cartelle di tabelle e database, nomi, nomi utente e modalità password dei profili di credenziali, mai la password del profilo. Apple ospita; non possiamo leggerlo. Sincronizzare password è separato e inizialmente spento, tramite iCloud Keychain cifrato end-to-end. Su Mac copre altri segreti scritti lì, come chiavi IA e vecchie licenze. I token account non sincronizzano. Mac richiede Pro o Team; iOS è gratuito. Handoff passa ID connessione e tabella, o nome/host senza tabella, tra dispositivi Apple senza credenziali. Vedi [controlli](https://docs.tablepro.app/account/sync).

### IA e strumenti esterni {#ai-tools}

L'IA invia direttamente al fornitore o modello locale scelto. Può inviare prompt, schema, SQL e conversazione. Allegare righe della griglia è spento inizialmente. Risultati di strumenti query autorizzati entrano anche nella conversazione e raggiungono il fornitore indipendentemente dall'interruttore. GitHub Copilot scarica un helper da npm e inizia con Send telemetry to GitHub acceso.

MCP è spento inizialmente e non parte così, nemmeno via bridge o abbinamento. Acceso, i client autenticati chiedono dati secondo i permessi concessi. Un client IA può inviare risultati al suo servizio. Server MCP esterni ricevono argomenti approvati. Vedi [controlli IA/MCP](https://docs.tablepro.app/account/privacy#ai).

## Siti e memoria browser {#website}

Server e Cloudflare ricevono IP, user agent e pagine. Cloudflare Web Analytics conta visite, provenienza, tempi di caricamento, categorie browser/sistema/dispositivo e paesi senza memoria browser o fingerprint. Il legittimo interesse è capire e mantenere il sito.

Google Analytics carica in Consent Mode. Prima di Allow manda un segnale senza cookie o ID salvato. Il consenso attiva cookie e misure di visite, download e acquisti. Memoria pubblicitaria, personalizzazione e dati pubblicitari sono sempre negati. Google dichiara che GA4 non memorizza IP.

Crisp carica su ogni pagina come in [assistenza](#support). Puntare o usare Tab su Buy carica lo script {merchant} da jsDelivr, che riceve IP/browser; il clic apre checkout. Iniziare il modulo carica Turnstile contro abusi, legittimo interesse. Paese e fuso suggeriscono lingua/sconti regionali per legittimo interesse; richieste senza cookie e risposte non conservate sulla pagina.

La prima visita crea `tablepro:attribution` per 90 giorni: tag/provenienza, pagina iniziale e data. Al checkout il server passa la fonte a {merchant} come metadati, la conserva nell'ordine e invia a PostHog con checkout/pagamento. Pagina e data non restano. La base è legittimo interesse nel misurare fonti d'acquisto. Richieste pubbliche di newsletter, acquisto e sconto omettono credenziali e non impostano cookie portale. Il portale non esegue script analitici, ma il server invia eventi.

### Documentazione {#docs}

Mintlify ospita docs.tablepro.app e riceve IP e dati del browser a ogni pagina. Il numero di stelle invia gli stessi dati a GitHub. PostHog, nell'UE, conta le visite ai docs. Lì non usa cookie e non salva ID nel tuo browser. Usa IP e dati del browser per distinguere le visite di uno stesso giorno. Il nostro interesse legittimo è sapere quali pagine vengono usate.

### Cookie e memoria {#cookies}

Cloudflare Web Analytics non salva nulla nel browser. Le pagine pubbliche non impostano cookie propri. Queste durate sono distinte dalla conservazione dei fornitori. La memoria necessaria mantiene accesso o scelta; consenso e interessi sono descritti qui.

| Nome/servizio | Scopo e avvio | Durata e controllo |
| --- | --- | --- |
| `_ga`, `_ga_<ID>` | Google Analytics dopo consenso | Fino a 2 anni; rifiutare elimina |
| `tablepro:analytics-consent` | Scelta necessaria, distinta sito/docs | Fino a cancellazione |
| `tablepro:attribution` | Fonte iniziale con checkout; legittimo interesse | 90 giorni |
| `theme`, `tablepro:language`, `tablepro:campaign-closed`, `tablepro:linux-install` | Aspetto, lingue scelte/scartate, avviso chiuso, metodo di installazione Linux scelto; legittimo interesse | Fino a cancellazione; tema portale distinto |
| `mintlify_anonymous_id` | ID docs dopo consenso locale | Fino a cancellazione o rifiuto |
| Cookie `crisp-client/` | Continuità chat dopo caricamento su ogni pagina; legittimo interesse | 6 mesi, rinnovati al ritorno |
| `__Host-tp_session` | Accesso necessario al portale | 30 giorni autenticato; massimo 10 minuti durante accesso; uscire elimina |
| `locale`, `context`, `sign-in-return-to` | Lingua, vista Personal/gruppo e ritorno; legittimo interesse | Primi due fino a cancellazione; ritorno 15 minuti |

Modifica il consenso con Cookie settings nel piè di pagina o qui:

<cookie-settings></cookie-settings>

## Destinatari {#sharing}

| Destinatario | Dati e scopo |
| --- | --- |
| [OVH]({ovhPrivacy}) | Server, dati del servizio, dati TablePro Sync e rapporti dei Mac dei gruppi OSMates |
| [Cloudflare]({cloudflarePrivacy}) | DNS/proxy, R2 e backup, documenti scolastici in attesa di verifica, Turnstile, Cloudflare Web Analytics |
| [Amazon Web Services]({awsPrivacy}) | E-mail Amazon SES, consegna e interazione; link CloudFront, eventi SNS/SQS; KMS firma diritti e file di attivazione OSMates |
| [PostHog EU]({posthogPrivacy}) | Analisi app/server/docs; ID senza nomi/e-mail; richieste dirette con IP; eventi server indicano TablePro o OSMates |
| [{merchant}]({merchantPrivacy}) | Merchant of record indipendente; checkout, fatturazione e acquisti; vende TablePro e OSMates |
| [Crisp]({crispPrivacy}) | Chat, browser/pagine e identità account autenticato; prodotto nelle chat del portale |
| [Google]({googlePrivacy}) | Analisi sito; accesso scelto |
| [Mintlify]({mintlifyPrivacy}) | Hosting docs |
| [GitHub]({githubPrivacy}) | Download, aggiornamenti, plugin, stelle, issue pubbliche e accesso facoltativo |
| [Apple]({applePrivacy}) | Accesso facoltativo; servizi e diagnostica nelle sezioni app/integrazioni |
| [Microsoft](https://privacy.microsoft.com/privacystatement) | Installazioni, aggiornamenti, rapporti d'uso e diagnostica del Microsoft Store nella sezione app |
| [jsDelivr]({jsdelivrPrivacy}) | Script checkout con IP/browser |

I membri ricevono contenuti e dettagli secondo il ruolo. Le integrazioni ricevono i dati diretti loro. Non vendiamo dati o li condividiamo per pubblicità. Altre divulgazioni solo se obbligatorie per legge. Si applicano anche le politiche dei fornitori.

## Luoghi di trattamento {#transfers}

OVH e Amazon SES sono a Singapore (`ap-southeast-1` per SES). Lo sono anche le chiavi AWS KMS che firmano i diritti di OSMates. PostHog è nell'UE; Crisp ha sede in Francia. {publisherName} opera dal Vietnam. Fornitori statunitensi, inclusi {merchant}, Google, GitHub, Cloudflare, Amazon Web Services e Mintlify, trattano negli USA. Archivi e backup possono riguardare altri paesi. Le garanzie SEE/Regno Unito usano clausole contrattuali standard o altri meccanismi approvati dei fornitori; Google usa anche EU-US Data Privacy Framework. Chiedi informazioni via [contatto](#controller).

## Conservazione {#retention}

Non abbiamo fissato limiti dove indicato. Eliminare l'account non elimina PostHog o Crisp. Scrivi via [contatto](#controller) per la cancellazione presso quei fornitori su richiesta.

| Dati | Conservazione e cancellazione |
| --- | --- |
| Analisi PostHog | Nessun limite fissato. Disattivare lascia eventi precedenti. Chiedi cancellazione. |
| Job e log server | I job mantengono rapporti durante invii/tentativi. I log servono a sicurezza e diagnosi. Nessun limite globale; nessuna promessa di zero copie. |
| Dispositivi | Anche rimossi, fino alla cancellazione account |
| Account e audit | Rimossi account, accessi, dispositivi, registrazioni dei file di attivazione, licenze e appartenenze. Vale per entrambi i prodotti e per il precedente ID di un account OSMates trasferito. Audit senza limite; rimossi campi e-mail e IP/user agent dell'autore, ma indirizzi nel testo libero possono restare. |
| Ordini e avvisi fornitori | Ordini per fisco/contabilità senza limite. Rimossi legami account/e-mail. Eventi {merchant}, Amazon SES e Apple restano; dati personali d'acquisto e destinatario/interazione e-mail sono ripuliti per l'account eliminato. |
| TablePro Sync | Record sincronizzati e cronologia query restano finché non li elimini, reimposti le chiavi o elimini l'account, anche dopo la fine del piano. Un elemento eliminato lascia un indicatore senza contenuto, così anche gli altri tuoi dispositivi lo eliminano. Una reimpostazione delle chiavi che parte senza dati elimina record sincronizzati e cronologia. Eliminare l'account li elimina subito, con chiavi e dispositivi; le tue modifiche alla libreria di un gruppo restano al gruppo senza il tuo nome. I backup conservano copie precedenti. |
| Team Library | Elementi cancellati mantengono ultima versione per sync. Cancellazione normale gruppo: libreria dopo 30 giorni, prima ripristinabile. Eliminare account dell'unico proprietario rimuove entrambi subito. Fine licenza non elimina. |
| Link condivisi | Un link resta fino alla sua data di fine o finché non viene revocato. Revocare un risultato ne elimina subito le righe, a meno che una segnalazione sul link sia aperta. Il resto, SQL compreso, viene eliminato dopo 7 giorni. Un link scaduto viene eliminato con le sue righe 7 giorni dopo la scadenza. Un link che rimuoviamo viene eliminato dopo 180 giorni. Le segnalazioni vengono eliminate con il loro link. Eliminare l'account di chi lo ha creato elimina subito il link. I link di un gruppo eliminato smettono subito di funzionare e vengono eliminati con il gruppo. I backup conservano copie precedenti. |
| Rapporti dei Mac OSMates | Un rapporto per Mac, sostituito da ogni nuovo, con l'ora di arrivo. Cancellato quando un proprietario o amministratore del gruppo rimuove il Mac o disattiva i rapporti, quando il suo membro esce dall'account o perde il posto, quando il piano del gruppo non include più i rapporti o il profilo nomina un altro gruppo, e quando l'account o il gruppo viene cancellato. Una traccia di ogni cancellazione (ID di dispositivo e gruppo, motivo e ora) resta senza limite di tempo, così un ripristino cancella di nuovo il rapporto. I backup conservano copie precedenti. |
| Autenticazione | Link/codici scadono in 15 minuti, cancellati 7 giorni dopo. Sessioni 30 giorni. Token scadono 90 giorni dopo uso, cancellati 30 dopo. Job e-mail mantengono testo chiaro fino alla pulizia: un giorno dopo invio o 7 dopo rinuncia. |
| Newsletter | Nuovi indirizzi non confermati dopo 30 giorni. Confermati/migrati fino a richiesta o eliminazione account con quell'indirizzo. Disiscrizione conserva indirizzo segnato come tale. |
| Soppressione | Indirizzi respinti/segnalati e prime/ultime date restano dopo cancellazione account/iscrizione per impedire invii. Nessun limite. |
| Google Analytics | Dati utente/evento: 2 mesi; rapporti totali standard separati |
| Cloudflare Web Analytics | Totali degli ultimi sei mesi disponibili |
| Assistenza | Crisp e posta fino a cancellazione, anche su richiesta. Nessun limite. |
| Pro per studenti e docenti | Un documento dell'istituto è eliminato alla decisione, o 14 giorni dopo l'invio se nessuno l'ha esaminato, e non entra mai nei backup. Il record della decisione (nome, istituto, ruolo, fascia d'età, hash della matricola, impronta del documento, paese della richiesta, consenso e decisione) resta fino a 12 mesi dopo la fine della Licenza concessa, o 12 mesi dopo un rifiuto, ed è eliminato con l'account. La fascia d'età resta fino all'eliminazione dell'account. |
| Backup e archivio migrazione | Nessun limite. Eliminare account non rimuove copie. La vecchia base completa include nomi/e-mail, licenze, ordini, gruppi, nomi dispositivi, iscritti, beta, posta, rapporti d'uso e log licenza con IP. Il precedente database account di OSMates viene eliminato 14 giorni dopo il passaggio dei suoi account; una copia finale resta con i backup. |

## Scelte e diritti {#rights}

Usa interruttori, Cookie settings del sito e disiscrizione. Revocare consenso vale per il futuro senza invalidare il passato. Gli interruttori non eliminano dati né fermano analisi server. In [Settings del portale]({account}) esporti o elimini account; non copre tutti i record conservati. L'esportazione esclude i dati TablePro Sync, conservati sui tuoi dispositivi.

Secondo residenza, chiedi accesso, rettifica, cancellazione, limitazione, portabilità o opposizione al legittimo interesse. Nessun account necessario: scrivi via [contatto](#controller). Possiamo chiedere dettagli per trovare i record, come ID installazione. Non inviare mai una chiave di licenza in chiaro per e-mail. Rispondiamo entro un mese. Puoi reclamare all'autorità di protezione dati. Obblighi legali possono limitare la cancellazione.

### Diritti regionali {#regional-rights}

**Residenti in California.** Il California Consumer Privacy Act ti dà il diritto di sapere quali informazioni personali raccogliamo, di chiederne l'eliminazione, di rifiutarne la vendita e di non subire un trattamento diverso per l'esercizio di questi diritti. Non vendiamo informazioni personali.

## Minori {#children}

Gli account TablePro sono per persone dai 13 anni in su. Sotto i 18 anni, o sotto la maggiore età del luogo in cui vivi, serve l'accordo di un genitore o tutore, come indicano le [condizioni](/it/terms#account). Pro per studenti e docenti chiede prima la fascia d'età, conserva solo quella fascia, rifiuta chi ha meno di 13 anni e accetta un documento dell'istituto solo dai 16 anni. Se ritieni che un minore di 13 anni ci abbia dato dati personali, contattaci e li elimineremo.

## Sicurezza {#security}

I servizi usano HTTPS. TablePro Sync cifra tutto ciò che sincronizza, e Team Library cifra le password, sul tuo dispositivo prima che lo lascino. Gli account non hanno password. Credenziali e token API di gruppo sono hash, salvo il job e-mail temporaneo in [conservazione](#retention). Accesso limitato a {publisherName} e [destinatari](#sharing). Nessun sistema è perfettamente sicuro. Segnala vulnerabilità nella [pagina sicurezza](/it/security#report).

## Modifiche {#changes}

La pagina mostra l'ultimo aggiornamento. Le versioni precedenti restano nella [cronologia pubblica del repository web]({webGithub}/commits/main/resources/data/legal/en/privacy.md). Aggiorniamo prima di nuove finalità, avvisiamo direttamente quando la legge lo impone e chiediamo nuovo consenso se necessario.
