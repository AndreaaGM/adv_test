<?php
namespace Adv\AddressMx\Console\Command;

use Magento\Framework\Console\Cli;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
//use Symfony\Component\Console\Input\InputArgument;
use Magento\Framework\App\ResourceConnection;

/**
 * Comando CLI para importar datos de Sepomex desde un archivo TXT.
 * Uso:
 *   bin/magento sepomex:import /var/www/magento-clean/CDMX.txt
 *   /ruta/al/archivo/CDMX.txt
 * Este comando leerá el archivo y lo insertará en la tabla adv_sepomex_data.
 */
class ImportSepomex extends Command
{
    /**
     * @var ResourceConnection
     */
    private $resource;

    public function __construct(ResourceConnection $resource)
    {
        $this->resource = $resource;
        parent::__construct();
    }
    protected function configure()
    {
        $this->setName('sepomex:import')
            ->setDescription('Import Sepomex data')
            ->addArgument(
                'file',
                \Symfony\Component\Console\Input\InputArgument::REQUIRED,
                'Path to Sepomex file'
            );

        parent::configure();
    }

    protected function execute(InputInterface $input, OutputInterface $output)
    {
        $filePath = $input->getArgument('file');

        if (!$filePath || !file_exists($filePath)) {
            $output->writeln('<error>Debe especificar un archivo válido</error>');
            return Cli::RETURN_FAILURE;
        }

        $connection = $this->resource->getConnection();
        $tableName = $connection->getTableName('adv_sepomex_data');

        $handle = fopen($filePath, 'r');

        if (!$handle) {
            $output->writeln('<error>No se pudo abrir el archivo</error>');
            return Cli::RETURN_FAILURE;
        }

        $rowCount = 0;

        while (($line = fgetcsv($handle, 0, '|')) !== false) {

            if (!isset($line[0]) || !isset($line[1])) {
                continue;
            }

            $connection->insert(
                $tableName,
                [
                    'cp'          => $line[0],
                    'colonia'     => $line[1],
                    'tipo_asenta' => $line[2] ?? null,
                    'municipio'   => $line[3] ?? null,
                    'estado'      => $line[4] ?? null,
                    'ciudad'      => $line[5] ?? null,
                    'zona'        => $line[12] ?? null
                ]
            );

            $rowCount++;
        }

        fclose($handle);

        $output->writeln("<info>Importación completada: {$rowCount} registros</info>");

        return Cli::RETURN_SUCCESS;
    }
}

   