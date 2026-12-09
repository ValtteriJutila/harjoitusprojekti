1. Aiheen kuvaus
Projektin aiheena on yksinkertainen treenipäiväkirjasovellus, jonka avulla käyttäjä voi tallentaa ja seurata omia kuntosaliharjoituksiaan.

Sovelluksen tarkoituksena on helpottaa harjoitusten kirjaamista ja tallentaa niiden tiedot tietokantaan. Käyttäjä pystyy lisäämään uusia harjoituksia, tarkastelemaan tallennettuja harjoituksia ja poistamaan niitä. Lisäksi sovellukseen voidaan toteuttaa harjoitusten muokkaaminen, kokonaismäärän näyttäminen ja hakutoiminto.

Harjoituksesta tallennetaan seuraavat tiedot:

Harjoituksen nimi
Päivämäärä
Kesto minuutteina
Kommentti
Toimintojen priorisointi
Must (pakolliset toiminnot):

Tallennettujen harjoitusten hakeminen ja näyttäminen tietokannasta.
Uuden harjoituksen lisääminen.
Harjoituksen poistaminen.
Should (tärkeät lisätoiminnot):

Tallennetun harjoituksen muokkaaminen.
Harjoitusten kokonaismäärän näyttäminen.
Could (mahdolliset lisätoiminnot):

Harjoitusten hakutoiminto, jolla käyttäjä voi etsiä harjoituksia.
Kommentin näyttäminen erikseen esimerkiksi harjoituksen lisätiedoissa.
Projektin ensisijainen tavoite on toteuttaa kaikki Must-toiminnot toimivaksi kokonaisuudeksi. Should- ja Could-toiminnot otetaan huomioon suunnittelussa, mutta niiden toteuttaminen riippuu käytettävissä olevasta ajasta.

2. Käytettävät tekniikat
HTML
CSS
PHP
MySQL
XAMPP
3. Toimintalogiikka
Harjoitusten hakeminen ja näyttäminen (Must)
Käyttäjä avaa sovelluksen.
PHP muodostaa yhteyden tietokantaan.
PHP hakee tallennetut harjoitukset tietokannasta.
Harjoitukset näytetään sivulla listana.
Jokaisesta harjoituksesta näytetään nimi, päivämäärä, kesto ja kommentti.
Harjoituksen lisääminen (Must)
Käyttäjä täyttää harjoituksen tiedot lomakkeeseen.
Käyttäjä painaa Lisää harjoitus -painiketta.
PHP tarkistaa lomakkeen tiedot.
PHP tallentaa harjoituksen tietokantaan.
Uusi harjoitus näytetään harjoituslistassa.
Harjoituksen poistaminen (Must)
Käyttäjä valitsee poistettavan harjoituksen.
Käyttäjä painaa Poista-painiketta.
PHP poistaa kyseisen harjoituksen tietokannasta sen yksilöllisen tunnisteen avulla.
Päivitetty harjoituslista näytetään käyttäjälle.
Harjoituksen muokkaaminen (Should)
Käyttäjä valitsee harjoituksen, jota haluaa muokata.
Sovellus näyttää harjoituksen nykyiset tiedot lomakkeessa.
Käyttäjä muuttaa haluamiaan tietoja.
Käyttäjä tallentaa muutokset.
PHP tarkistaa tiedot ja päivittää harjoituksen tietokantaan.
Päivitetyt tiedot näytetään harjoituslistassa.
Harjoitusten kokonaismäärän näyttäminen (Should)
Käyttäjä avaa sovelluksen.
PHP laskee tietokannasta tallennettujen harjoitusten määrän.
Kokonaismäärä näytetään käyttäjälle esimerkiksi harjoituslistan yläpuolella.
Määrä päivittyy automaattisesti, kun harjoituksia lisätään tai poistetaan.
Harjoitusten hakutoiminto (Could)
Käyttäjä kirjoittaa hakukenttään etsimänsä harjoituksen nimen.
Käyttäjä käynnistää haun.
PHP hakee tietokannasta hakuehtoa vastaavat harjoitukset.
Hakutulokset näytetään käyttäjälle harjoituslistassa.
Kommentin erillinen näyttäminen (Could)
Käyttäjä avaa haluamansa harjoituksen lisätiedot.
Sovellus näyttää harjoituksen kommentin erikseen.
Kommentti voidaan näyttää esimerkiksi erillisessä näkymässä tai avattavassa lisätietokentässä.
4. Tietokannan rakenne
Tietokannan nimi on treenipaivakirja ja taulun nimi on harjoitukset.


Kenttä	Tietotyyppi	Selitys
id	INT, PRIMARY KEY, AUTO_INCREMENT	Harjoituksen yksilöllinen tunniste
nimi	VARCHAR(100)	Harjoituksen nimi
paivamaara	DATE	Harjoituksen päivämäärä
kesto	INT	Harjoituksen kesto minuutteina
kommentti	TEXT	Harjoituksen kommentti

5. Käyttöliittymän kuvaus
Sovelluksen käyttöliittymästä tehdään yksinkertainen ja selkeä. Käyttöliittymän tavoitteena on, että harjoitusten lisääminen ja tarkasteleminen on mahdollisimman helppoa.

Pääsivulla on kaksi pääosiota:

Harjoituksen lisääminen

Lomake, johon täytetään harjoituksen nimi, päivämäärä, kesto ja kommentti.
Lisää harjoitus -painike, jolla harjoitus tallennetaan tietokantaan.
Tallennetut harjoitukset

Lista tietokantaan tallennetuista harjoituksista.
Jokaisesta harjoituksesta näytetään nimi, päivämäärä, kesto ja kommentti.
Jokaisen harjoituksen kohdalla on Poista-painike.
Mahdollisina lisäominaisuuksina käyttöliittymään voidaan lisätä harjoituksen muokkauspainike, harjoitusten kokonaismäärän näyttö, hakukenttä sekä kommenttien erillinen näyttäminen.

Ulkoasu toteutetaan HTML:llä ja CSS:llä.

6. Backlog ja tuntiarviot
Projektin tehtävät on jaettu Must-, Should- ja Could-prioriteetteihin. Tuntiarviot perustuvat projektin tämänhetkiseen suunnitelmaan ja Trello-taulun tehtäviin.

Must – pakolliset tehtävät

Tehtävä	Arvioitu aika
Projektin kansiorakenteen tekeminen	0,5 h
MySQL-tietokannan luominen ja PHP-tietokantayhteyden tekeminen	1 h
Harjoituksen lisäyslomakkeen tekeminen	3 h
Harjoitusten hakeminen ja näyttäminen tietokannasta	2 h
Harjoitusten tallentaminen tietokantaan	2 h
Harjoituksen poistamisen toteuttaminen	3 h
CSS-tyylien tekeminen	1,5 h
Sovelluksen testaaminen	1 h
Yhteensä	14 h

Should – tärkeät lisätoiminnot
Tehtävä	Arvioitu aika
Harjoituksen tietojen muokkaamisen toteuttaminen	1 h
Harjoitusten kokonaismäärän näyttäminen	1 h
Yhteensä	2 h

Could – mahdolliset lisätoiminnot
Tehtävä	Arvioitu aika
Harjoitusten hakutoiminnon toteuttaminen	2 h
Kommentin erillisen näyttämisen toteuttaminen	1 h
Yhteensä	3 h
Projektin kokonaisarvio

Prioriteetti	Tuntiarvio
Must	14 h
Should	2 h
Could	3 h
Kaikki toiminnot yhteensä	19 h
Tuntiarviot ovat suuntaa antavia eli saattaa muuttua, kun projekti etenee.