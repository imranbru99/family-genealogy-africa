<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A naming ceremony'],
            [
                'title' => 'A naming ceremony',
                'happened_on' => 'The eighth day or the family\'s day',
                'place' => 'Yoruba, Akan, and others',
                'summary' => 'Yoruba naming and Akan outdooring are different rites on different days.',
                'practice' => 'Store the people named on the card, not a merged script.',
                'source' => 'Family rite',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A praise name'],
            [
                'title' => 'A praise name',
                'happened_on' => 'Spoken, not always written',
                'place' => 'Griots and family elders',
                'summary' => 'Some lineages are recited by a griot. Writing them down can be a loss.',
                'practice' => 'Record only what the family asks you to keep.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Name the dance'],
            [
                'title' => 'Name the dance',
                'happened_on' => 'A specific step',
                'place' => 'One people at a time',
                'summary' => 'Adowa is Akan. Indlamu is Zulu. Sabar is Wolof. The app refuses a single African dance.',
                'practice' => 'One card, one people.',
                'source' => 'Dance custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Timkat'],
            [
                'title' => 'Timkat',
                'happened_on' => '19 January',
                'place' => 'Ethiopia',
                'summary' => 'Ethiopian Orthodox Epiphany. 2026 is not a Gregorian leap year, so the usual date is 19 January. Tabots are carried to water.',
                'practice' => 'Name the church. This is not a festival of West Africa.',
                'source' => 'Ethiopian calendar custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Kaapse Klopse'],
            [
                'title' => 'Kaapse Klopse',
                'happened_on' => '2 January',
                'place' => 'Cape Town',
                'summary' => 'The minstrel parade through the Bo-Kaap and the city. Satin suits and a drum.',
                'practice' => 'It belongs to Cape Town\'s history, including slavery and the Tweede Nuwe Jaar. Do not call it a generic African dance.',
                'source' => 'Cape Town public custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Homowo'],
            [
                'title' => 'Homowo',
                'happened_on' => 'Harvest, by the Ga calendar',
                'place' => 'Accra',
                'summary' => 'The Ga harvest festival. Kpokpoi is the food. The date is set by the Ga traditional council, not by a January planner.',
                'practice' => 'Write Homowo only for Ga families. Do not schedule it for Lagos.',
                'source' => 'Ga custom',
            ]
        );
    }
}
