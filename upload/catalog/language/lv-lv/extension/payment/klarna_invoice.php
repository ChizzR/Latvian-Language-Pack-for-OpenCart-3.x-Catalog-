<?php
// Text
$_['text_title']				= 'Klarna Invoice - Apmaksāt 14 dienu laikā';
$_['text_terms_fee']			= '<span id="klarna_invoice_toc"></span> (+%s)<script type="text/javascript">var terms = new Klarna.Terms.Invoice({el: \'klarna_invoice_toc\', eid: \'%s\', country: \'%s\', charge: %s});</script>';
$_['text_terms_no_fee']			= '<span id="klarna_invoice_toc"></span><script type="text/javascript">var terms = new Klarna.Terms.Invoice({el: \'klarna_invoice_toc\', eid: \'%s\', country: \'%s\'});</script>';
$_['text_additional']			= 'Klarna Invoice ir nepieciešama papildu informācija, pirms viņi var apstrādāt jūsu pasūtījumu.';
$_['text_male']					= 'Vīrietis';
$_['text_female']				= 'Sieviete';
$_['text_year']					= 'Gads';
$_['text_month']				= 'Mēnesis';
$_['text_day']					= 'Diena';
$_['text_comment']				= 'Klarna rēķina ID: %s. ' . "\n" . '%s/%s: %.4f';
$_['text_trems_description']    = 'Es piekrītu nodot datus, kas nepieciešami rēķina apstrādei un identitātes un kredītspējas pārbaudei, uzņēmumam Klarna. Es varu jebkurā laikā atsaukt savu <a href="https://online.klarna.com/consent_de.yaws" target="_blank">piekrišanu</a> ar spēkā nākotni nākotnē.';

// Entry
$_['entry_gender']				= 'Dzimums';
$_['entry_pno']					= 'Personas numurs';
$_['entry_dob']					= 'Dzimšanas datums';
$_['entry_phone_no']			= 'Tālruņa numurs';
$_['entry_street']				= 'Iela';
$_['entry_house_no']			= 'Mājas Nr.';
$_['entry_house_ext']			= 'Mājas papildinājums';
$_['entry_company']				= 'Uzņēmuma reģistrācijas numurs';

// Help
$_['help_pno']					= 'Lūdzu, šeit ievadiet savu sociālās apdrošināšanas numuru.';
$_['help_phone_no']				= 'Lūdzu, ievadiet savu tālruņa numuru.';
$_['help_street']				= 'Lūdzu, ņemiet vērā, ka piegāde var notikt tikai uz reģistrēto adresi, maksājot ar Klarna.';
$_['help_house_no']				= 'Lūdzu, ievadiet savu mājas numuru.';
$_['help_house_ext']			= 'Lūdzu, šeit ievadiet mājas papildinājumu. Piemēram, A, B, C, Sarkans, Zils utt.';
$_['help_company']				= 'Lūdzu, ievadiet savu uzņēmuma reģistrācijas numuru';

// Error
$_['error_deu_terms']			= 'Jums ir jāpiekrīt Klarna konfidencialitātes politikai (Datenschutz)';
$_['error_address_match']		= 'Rēķina un piegādes adresēm ir jāsakrīt, ja vēlaties izmantot Klarna Invoice';
$_['error_network']				= 'Radās kļūda, savienojoties ar Klarna. Lūdzu, mēģiniet vēlāk.';