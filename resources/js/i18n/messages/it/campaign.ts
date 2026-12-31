import type { Messages } from '../../types.ts';

export default {
    "name": "Capodanno",
    "banner": {
        "label": "Offerta di Capodanno",
        "message": "−{percent}% su Pro, una tantum e annuale.",
        "short": "−{percent}% su Pro",
        "cta": "Vedi l’offerta",
        "close": "Chiudi l’avviso di Capodanno"
    },
    "offer": {
        "tag": "Capodanno: −{percent}%",
        "firstYear": "Per il primo anno, poi {price} all’anno.",
        "listPrice": "Prezzo di listino {price}"
    },
    "code": {
        "label": "Codice",
        "applied": "Applicato automaticamente quando acquisti da questo sito.",
        "copyLabel": "il codice sconto"
    },
    "countdown": {
        "endsIn": "Termina tra",
        "startsIn": "Inizia tra",
        "until": "Fino al {date} alle {time} UTC",
        "from": "Dal {date} alle {time} UTC",
        "units": {
            "days": {
                "one": "giorno",
                "other": "giorni"
            },
            "hours": "ore",
            "minutes": "min",
            "seconds": "sec"
        }
    },
    "notice": {
        "headline": "−{percent}%",
        "product": "TablePro Pro",
        "window": "Pro una tantum e Pro annuale, fino al {endsOn} alle {endsAtTime} UTC.",
        "lifetime": "Pro una tantum",
        "lifetimeDetail": "Un solo pagamento. Tutti gli aggiornamenti e le nuove funzionalità Pro.",
        "yearly": "Pro annuale",
        "buy": "Acquista Pro una tantum a {price}",
        "both": "Vedi le due offerte",
        "later": "Non ora",
        "footnote": "Pro mensile e Team non sono in promozione. Prezzi di listino dal {listPriceSince}.",
        "card": "Capodanno: −{percent}% su Pro",
        "cardPrice": "Pro una tantum a {price}."
    }
} satisfies Messages['campaign'];
