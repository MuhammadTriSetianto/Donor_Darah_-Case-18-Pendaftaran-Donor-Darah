<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformedConsent extends Model
{
    public const VERSION = 'consent-1';

    public const DOCUMENTS = [
        'consent-1' => 'Saya memahami tujuan pengambilan darah untuk donasi dan dapat bertanya kepada petugas tentang prosedur serta risikonya, termasuk rasa tidak nyaman, memar, atau pusing. Saya dapat menolak atau menarik persetujuan sebelum tindakan. Saya akan menyampaikan pertanyaan kepada petugas sebelum memutuskan.',
    ];

    public const LABELS = ['agreed' => 'Disetujui donor', 'declined' => 'Ditolak donor', 'withdrawn' => 'Ditarik donor', 'confirmed' => 'Dikonfirmasi petugas'];

    protected $guarded = ['id'];
}
