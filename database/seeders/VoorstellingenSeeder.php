<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Voorstelling;
class VoorstellingenSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         Voorstelling::insert([
            [
                'titel' => 'Romeo en Julia',
                'maker1' => 'William Shakespeare',
                'maker2' => 'Jan de Vries',
                'beschrijving' => 'Een tragisch liefdesverhaal over twee jonge geliefden.',
                'duur_minuten' => 120,
                'minimumleeftijd' => 12,
                'ticketprijs' => 25,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'De Kleine Prins',
                'maker1' => 'Antoine de Saint-Exupery',
                'maker2' => 'Lisa Bakker',
                'beschrijving' => 'Een magisch verhaal over vriendschap en avontuur.',
                'duur_minuten' => 90,
                'minimumleeftijd' => 6,
                'ticketprijs' => 15,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Hamlet',
                'maker1' => 'William Shakespeare',
                'maker2' => 'Pieter Jansen',
                'beschrijving' => 'Een prins worstelt met wraak en verraad.',
                'duur_minuten' => 150,
                'minimumleeftijd' => 16,
                'ticketprijs' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Alice in Wonderland',
                'maker1' => 'Lewis Carroll',
                'maker2' => 'Sophie Visser',
                'beschrijving' => 'Een meisje belandt in een wonderlijke fantasiewereld.',
                'duur_minuten' => 75,
                'minimumleeftijd' => 4,
                'ticketprijs' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'De Vliegende Hollander',
                'maker1' => 'Richard Wagner',
                'maker2' => 'Mark de Boer',
                'beschrijving' => 'Een mysterieuze zeeman is gedoemd eeuwig rond te varen.',
                'duur_minuten' => 135,
                'minimumleeftijd' => 12,
                'ticketprijs' => 35,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Sneeuwwitje',
                'maker1' => 'Gebroeders Grimm',
                'maker2' => 'Emma Peters',
                'beschrijving' => 'Een sprookje over een prinses en zeven dwergen.',
                'duur_minuten' => 60,
                'minimumleeftijd' => 4,
                'ticketprijs' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'De Laatste Dans',
                'maker1' => 'Thomas Willems',
                'maker2' => 'Nina Smit',
                'beschrijving' => 'Een emotioneel verhaal over liefde en afscheid.',
                'duur_minuten' => 100,
                'minimumleeftijd' => 14,
                'ticketprijs' => 22,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Peter Pan',
                'maker1' => 'J.M. Barrie',
                'maker2' => 'Laura Mulder',
                'beschrijving' => 'Een avontuurlijk verhaal over een jongen die nooit volwassen wordt.',
                'duur_minuten' => 85,
                'minimumleeftijd' => 6,
                'ticketprijs' => 18,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'De Notenkraker',
                'maker1' => 'Pjotr Tsjaikovski',
                'maker2' => 'David Bos',
                'beschrijving' => 'Een magisch kerstverhaal vol muziek en dans.',
                'duur_minuten' => 110,
                'minimumleeftijd' => 6,
                'ticketprijs' => 28,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'titel' => 'Nacht in het Museum',
                'maker1' => 'Sanne Dekker',
                'maker2' => 'Tom Meijer',
                'beschrijving' => 'Een komisch avontuur waarin museumstukken tot leven komen.',
                'duur_minuten' => 95,
                'minimumleeftijd' => null,
                'ticketprijs' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
    }

