<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;

class CustomersTemplateExport implements FromArray, WithHeadings, WithTitle, WithStrictNullComparison
{
    /**
     * @return array
     */
    public function array(): array
    {
        // Retourne des données d'exemple pour le template
        return [
            [
                'individual',
                'John',
                'Doe',
                '',
                'john.doe@example.com',
                '+33123456789',
                '+33612345678',
                '123 Rue Example',
                'Paris',
                '75001',
                'France'
            ],
            [
                'company',
                '',
                '',
                'Entreprise ABC',
                'contact@entreprise-abc.com',
                '+33198765432',
                '+33698765432',
                '456 Avenue Test',
                'Lyon',
                '69002',
                'France'
            ],
            [
                'individual',
                'Marie',
                'Martin',
                '',
                'marie.martin@example.com',
                '+33155556666',
                '+33655556666',
                '789 Boulevard Sample',
                'Marseille',
                '13001',
                'France'
            ]
        ];
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'type',
            'first_name',
            'last_name',
            'company_name',
            'email',
            'phone',
            'mobile',
            'address',
            'city',
            'postal_code',
            'country'
        ];
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Customers Template';
    }
}