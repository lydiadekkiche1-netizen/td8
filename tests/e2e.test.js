import { Selector } from 'testcafe';

fixture('Formulaire nom')
    .page('http://localhost:8000/index.php');

test('Le nom saisi s\'affiche en majuscules', async t => {
    await t
        .typeText('#nom', 'dupont')
        .click('#enregistrer')
        .expect(Selector('#resultat').innerText).eql('DUPONT');
});