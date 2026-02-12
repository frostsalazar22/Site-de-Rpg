<?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Cenario;
use App\Models\Equipamento;
use App\Models\Habilidade;
use App\Models\Magia;
use App\Models\Personagem;
use Spatie\Browsershot\Browsershot;
use Illuminate\Http\Request;

class PdfController extends Controller
{
    // ========================================
    // CONFIGURAÇÕES CENTRALIZADAS
    // ========================================

    /**
     * Configurações padrão do PDF
     */
    protected array $defaultConfig = [
        'paper'       => 'A4',
        'orientation' => 'portrait',
        'options'     => [
            'encoding'                 => 'UTF-8',
            'enable-local-file-access' => true,
            'dpi'                      => 150,
            'margin-top'               => 0,
            'margin-bottom'            => 0,
            'margin-left'              => 0,
            'margin-right'             => 0,
            'print-media-type'         => true,
            'no-outline'               => true,
            'disable-smart-shrinking'  => true,
            'timeout'                  => 60,
        ],
    ];

    /**
     * Cores temáticas por entidade
     */
    protected array $entityColors = [
        'criatura'    => '#d45d5d',
        'cenario'     => '#c9a961',
        'equipamento' => '#daa520',
        'habilidade'  => '#4ea777',
        'magia'       => '#9370db',
        'personagem'  => '#5b9bd5',
    ];

    // ========================================
    // HELPER: RESOLVER IMAGEM
    // ========================================

    /**
     * Resolve a imagem da entidade para uso no PDF.
     * - imagem_tipo = 'url': retorna a URL diretamente
     * - imagem_tipo = 'arquivo': converte para base64
     * Retorna a src da imagem pronta para usar no <img>.
     */
    protected function resolveImage($entity): string
    {
        if (!$entity->imagem_valor) {
            return '';
        }

        if ($entity->imagem_tipo === 'url') {
            return $entity->imagem_valor;
        }

        // Imagem armazenada localmente
        $imagePath = storage_path('app/public/' . $entity->imagem_valor);

        if (!file_exists($imagePath)) {
            return '';
        }

        $imageData = base64_encode(file_get_contents($imagePath));
        $mimeType = mime_content_type($imagePath);

        return 'data:' . $mimeType . ';base64,' . $imageData;
    }

    /**
     * Carrega o CSS de um arquivo e retorna como string.
     */
    protected function loadCss(string $filename): string
    {
        $cssPath = public_path("css/pdf/{$filename}");
        
        if (!file_exists($cssPath)) {
            return '';
        }
        
        return file_get_contents($cssPath);
    }

    // ========================================
    // HELPER: GERAR PDF
    // ========================================

    /**
     * Gera o PDF a partir de uma view e dados usando Browsershot.
     */
    protected function generatePdf(string $view, array $data, ?array $configOverrides = null)
    {
        $config = $configOverrides ?? $this->defaultConfig;

        // Renderiza a view para HTML
        $html = view($view, $data)->render();

        // Salva HTML temporariamente para debug (opcional)
        // file_put_contents(storage_path('app/debug_pdf.html'), $html);

        // Configura o Browsershot com opções otimizadas
        $browsershot = Browsershot::html($html)
            ->format($config['paper'])
            ->margins(
                $config['options']['margin-top'],
                $config['options']['margin-right'],
                $config['options']['margin-bottom'],
                $config['options']['margin-left']
            )
            ->timeout($config['options']['timeout'] ?? 60)
            ->showBackground()
            ->waitUntilNetworkIdle(false) // Desabilita espera por rede (CSS é inline)
            ->delay(500) // Aguarda 500ms para garantir renderização
            ->emulateMedia('screen') // Mudado para screen para manter estilos
            ->newHeadless()
            ->noSandbox()
            ->dismissDialogs()
            ->setOption('args', [
                '--disable-web-security',
                '--no-sandbox',
                '--disable-setuid-sandbox',
                '--disable-dev-shm-usage',
                '--disable-gpu',
                '--disable-software-rasterizer',
                '--disable-extensions',
                '--font-render-hinting=none',
                '--force-color-profile=srgb'
            ])
            ->setOption('printBackground', true)
            ->setOption('preferCSSPageSize', true);

        // Retorna o conteúdo do PDF
        return $browsershot->pdf();
    }

    /**
     * Valida sessão e propriedade da entidade.
     */
    protected function validateOwnership($entity)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        if ($entity->user_id !== $user['id']) {
            abort(404, "Entidade não encontrada");
        }

        return null; // OK
    }

    // ========================================
    // EXPORTAR PDFs
    // ========================================

    public function exportarCriatura(Criatura $criatura)
    {
        $redirect = $this->validateOwnership($criatura);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($criatura);
        $entityColor = $this->entityColors['criatura'];

        try {
            $pdfContent = $this->generatePdf('pdf.criatura', [
                'criatura'    => $criatura,
                'imageSrc'    => $imageSrc,
                'entityColor' => $entityColor,
            ]);

            $filename = 'ficha_' . str_replace(' ', '_', $criatura->nome) . '.pdf';
            
            return response()->streamDownload(function () use ($pdfContent) {
                echo $pdfContent;
            }, $filename, ['Content-Type' => 'application/pdf']);
            
        } catch (\Exception $e) {
            // Log do erro para debug
            \Log::error('Erro ao gerar PDF: ' . $e->getMessage());
            
            // Retorna para a página anterior com mensagem de erro
            return back()->with('error', 'Erro ao gerar PDF: ' . $e->getMessage());
        }
    }

    public function exportarCenario(Cenario $cenario)
    {
        $redirect = $this->validateOwnership($cenario);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($cenario);
        $entityColor = $this->entityColors['cenario'];

        $pdfContent = $this->generatePdf('pdf.cenario', [
            'cenario'     => $cenario,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);

        $filename = 'ficha_' . str_replace(' ', '_', $cenario->nome) . '.pdf';
        
        return response()->streamDownload(function () use ($pdfContent) {
            echo $pdfContent;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function exportarEquipamento(Equipamento $equipamento)
    {
        $redirect = $this->validateOwnership($equipamento);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($equipamento);
        $entityColor = $this->entityColors['equipamento'];

        $pdfContent = $this->generatePdf('pdf.equipamento', [
            'equipamento' => $equipamento,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);

        $filename = 'ficha_' . str_replace(' ', '_', $equipamento->nome) . '.pdf';
        
        return response()->streamDownload(function () use ($pdfContent) {
            echo $pdfContent;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function exportarHabilidade(Habilidade $habilidade)
    {
        $redirect = $this->validateOwnership($habilidade);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($habilidade);
        $entityColor = $this->entityColors['habilidade'];

        $pdfContent = $this->generatePdf('pdf.habilidade', [
            'habilidade'  => $habilidade,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);

        $filename = 'ficha_' . str_replace(' ', '_', $habilidade->nome) . '.pdf';
        
        return response()->streamDownload(function () use ($pdfContent) {
            echo $pdfContent;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function exportarMagia(Magia $magia)
    {
        $redirect = $this->validateOwnership($magia);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($magia);
        $entityColor = $this->entityColors['magia'];

        $pdfContent = $this->generatePdf('pdf.magia', [
            'magia'       => $magia,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);

        $filename = 'ficha_' . str_replace(' ', '_', $magia->nome) . '.pdf';
        
        return response()->streamDownload(function () use ($pdfContent) {
            echo $pdfContent;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    public function exportarPersonagem(Personagem $personagem)
    {
        $redirect = $this->validateOwnership($personagem);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($personagem);
        $entityColor = $this->entityColors['personagem'];

        $pdfContent = $this->generatePdf('pdf.personagem', [
            'personagem'  => $personagem,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);

        $filename = 'ficha_' . str_replace(' ', '_', $personagem->nome) . '.pdf';
        
        return response()->streamDownload(function () use ($pdfContent) {
            echo $pdfContent;
        }, $filename, ['Content-Type' => 'application/pdf']);
    }

    // ========================================
    // PREVIEW (para debug/comparação no browser)
    // ========================================

    /**
     * Renderiza o HTML do PDF no browser para comparação visual.
     * Uso: /pdf/preview/criatura/{id}
     */
    public function previewCriatura(Criatura $criatura)
    {
        $redirect = $this->validateOwnership($criatura);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($criatura);
        $entityColor = $this->entityColors['criatura'];

        return view('pdf.criatura', [
            'criatura'    => $criatura,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);
    }

    public function previewCenario(Cenario $cenario)
    {
        $redirect = $this->validateOwnership($cenario);
        if ($redirect) return $redirect;

        return view('pdf.cenario', [
            'cenario'     => $cenario,
            'imageSrc'    => $this->resolveImage($cenario),
            'entityColor' => $this->entityColors['cenario'],
        ]);
    }

    public function previewEquipamento(Equipamento $equipamento)
    {
        $redirect = $this->validateOwnership($equipamento);
        if ($redirect) return $redirect;

        return view('pdf.equipamento', [
            'equipamento' => $equipamento,
            'imageSrc'    => $this->resolveImage($equipamento),
            'entityColor' => $this->entityColors['equipamento'],
        ]);
    }

    public function previewHabilidade(Habilidade $habilidade)
    {
        $redirect = $this->validateOwnership($habilidade);
        if ($redirect) return $redirect;

        return view('pdf.habilidade', [
            'habilidade'  => $habilidade,
            'imageSrc'    => $this->resolveImage($habilidade),
            'entityColor' => $this->entityColors['habilidade'],
        ]);
    }

    public function previewMagia(Magia $magia)
    {
        $redirect = $this->validateOwnership($magia);
        if ($redirect) return $redirect;

        return view('pdf.magia', [
            'magia'       => $magia,
            'imageSrc'    => $this->resolveImage($magia),
            'entityColor' => $this->entityColors['magia'],
        ]);
    }

    public function previewPersonagem(Personagem $personagem)
    {
        $redirect = $this->validateOwnership($personagem);
        if ($redirect) return $redirect;

        return view('pdf.personagem', [
            'personagem'  => $personagem,
            'imageSrc'    => $this->resolveImage($personagem),
            'entityColor' => $this->entityColors['personagem'],
        ]);
    }

    // ========================================
    // TESTE: Comparação visual
    // ========================================

    /**
     * Página de comparação lado a lado:
     * - Lado esquerdo: preview do blade (como DomPDF vai renderizar)
     * - Lado direito: referência HTML estática (criatura.html)
     */
    public function comparar(Criatura $criatura)
    {
        $redirect = $this->validateOwnership($criatura);
        if ($redirect) return $redirect;

        $imageSrc = $this->resolveImage($criatura);
        $entityColor = $this->entityColors['criatura'];

        return view('pdf.comparar', [
            'criatura'    => $criatura,
            'imageSrc'    => $imageSrc,
            'entityColor' => $entityColor,
        ]);
    }
}
