async function dodajUsluguUTermin(usluga) {
    let tr = document.createElement('tr');
    tr.dataset.usluga_id = usluga.id;

    let td1 = document.createElement('td');
    td1.innerHTML = usluga.naziv;

    let td2 = document.createElement('td');
    let btn1 = document.createElement('button');
    btn1.classList.add('btnObrisiUslugu', 'btn', 'btn-primary');
    btn1.innerHTML = '<i class="fas fa-trash fa-sm text-white-50"></i>';

    btn1.addEventListener("click", async function() {
        if (confirm("Potvrdi brisanje ovog reda")) {
            let usluga_id = this.parentNode.parentNode.dataset.usluga_id;


                let response = await fetch(`/api/termin.usluga.detach/${termin_id}`, {
                    method: "DELETE",
                    headers: {
                        "Content-Type": "application/json",
                    },
                    body: JSON.stringify({ usluga_id: usluga_id })
                });



                let obrisanaUsluga = await response.json();
                console.log(obrisanaUsluga); // Prikazuje ceo objekat usluge koji je obrisan
                //sada znam i sta sam obrisala
                //treba da dohvatim red ciji je id
                //i da to sklonim iz tabele
                // ovo trazim i brisem: #tabela_usluga > tr.data-usluga_id = obrisani.id

                let redZaBrisanje = document.querySelector(`#tabela_usluga > tr[data-usluga_id="${obrisanaUsluga.id}"]`);
                if (redZaBrisanje) {
                    redZaBrisanje.parentNode.removeChild(redZaBrisanje);
                    alert("Red je obrisan");
                } else {
                    alert("Greška prilikom pronalaženja reda za brisanje.");
                }

        }
    });

    td2.appendChild(btn1);
    tr.appendChild(td1);
    tr.appendChild(td2);

    document.getElementById('tabela_usluga').appendChild(tr);
}

async function ucitajZakazaneUsluge() {
    document.getElementById('tabela_usluga').innerHTML = '';
    try {
        let response = await fetch(`/api/termin/usluge/${termin_id}`);
        if (!response.ok) {
            throw new Error('HTTP status ' + response.status);
        }
        let redovi = await response.json();
        console.log(redovi); // Prikazuje podatke koje dobijate sa servera

        for (let i = 0; i < redovi.length; i++) {
            dodajUsluguUTermin(redovi[i]);
        }
    } catch (error) {
        console.error('Došlo je do greške prilikom učitavanja usluga:', error);
        alert("Došlo je do greške prilikom učitavanja usluga.");
    }
}

window.addEventListener("load", function() {
   termin_id = document.getElementById('termin_id').value;
    ucitajZakazaneUsluge();

    document.getElementById('btnDodajUslugu').addEventListener("click", async function() {
        let novaUslugaId = document.getElementById('novaUslugaSelect').value;
        try {
            let response = await fetch(`/api/termin.usluga.attach/${termin_id}`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                },
                body: JSON.stringify({ usluga_id: novaUslugaId })
            });

            if (!response.ok) {
                throw new Error('HTTP status ' + response.status);
            }

            let novaUsluga = await response.json();
            console.log(novaUsluga); // Prikazuje novododatu uslugu
            document.getElementById('novaUslugaSelect').value = '';
            dodajUsluguUTermin(novaUsluga);
        } catch (error) {
            console.error('Došlo je do greške prilikom dodavanja usluge:', error);
            alert("Došlo je do greške prilikom dodavanja usluge.");
        }
    });
});
