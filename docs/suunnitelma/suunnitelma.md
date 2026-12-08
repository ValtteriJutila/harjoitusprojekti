**Toimintalogiikka**

**Harjoitusten näyttäminen:**

Käyttäjä avaa sovelluksen.

PHP hakee harjoitukset tietokannasta.

Harjoitukset näytetään sivulla.



**Harjoituksen lisääminen:**

Käyttäjä täyttää harjoituksen tiedot lomakkeeseen.

Käyttäjä painaa Lisää harjoitus -painiketta.

PHP tarkistaa tiedot ja tallentaa ne tietokantaan.

Uusi harjoitus näytetään harjoituslistassa.



**Harjoituksen poistaminen:**

Käyttäjä valitsee poistettavan harjoituksen.

Käyttäjä painaa Poista-painiketta.

PHP poistaa harjoituksen tietokannasta.

Päivitetty harjoituslista näytetään käyttäjälle.



**Tietokannan rakenne**

**Kenttä		Tietotyyppi		Selitys**

id		int			harjoituksen yksilöllinen tunniste

nimi		VARCHAR	(100)		harjoituksen nimi

paivamaara	DATE			Harjoituksen päivämäärä

kesto		INT			Harjoituksen kesto minuutteina

kommentti	TEXT			harjoituksen kommentti		



**Käyttöliittymän kuvaus**

Sovelluksen käyttöliittymästä tehdään yksinkertainen ja selkeä.

Pääsivulla on kaksi osiota:



**Harjoituksen lisääminen**

Lomake, johon täytetään harjoituksen nimi, päivämäärä, kesto ja kommentti.

Lisää harjoitus -painike, jolla harjoitus tallennetaan.



**Tallennetut harjoitukset**

Lista tietokantaan tallennetuista harjoituksista.

Jokaisesta harjoituksesta näytetään nimi, päivämäärä, kesto ja kommentti.

Jokaisen harjoituksen kohdalla on Poista-painike.

Ulkoasu toteutetaan HTML:llä ja CSS:llä.

