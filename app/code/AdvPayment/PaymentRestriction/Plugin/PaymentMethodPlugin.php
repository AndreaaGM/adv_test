<?php
declare(strict_types=1);

namespace AdvPayment\PaymentRestriction\Plugin;

use Magento\Quote\Api\CartRepositoryInterface;
use AdvPayment\PaymentRestriction\Model\PaymentRestrictionService;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Exception\LocalizedException;


/**
 * Intercepta la obtención de métodos de pagO en checkout.
 * Modifica el resultado eliminando métodos no permitidos por las reglas del carrito.
 */
class PaymentMethodPlugin
{

    /**
     * @var CartRepositoryInterface
     */
    private CartRepositoryInterface $quoteRepository;

    /**
     * @var PaymentRestrictionService
     */
    private PaymentRestrictionService $restrictionService;
    
    /**
     * Summary of messageManager
     * @var ManagerInterface
     */
    private ManagerInterface $messageManager;


    /**
     * Summary of __construct
     * @param CartRepositoryInterface $quoteRepository
     * @param PaymentRestrictionService $restrictionService
     * @param ManagerInterface $messageManager
     */
    public function __construct(
        CartRepositoryInterface $quoteRepository,
        PaymentRestrictionService $restrictionService,
        ManagerInterface $messageManager
    ) {
        $this->quoteRepository = $quoteRepository;
        $this->restrictionService = $restrictionService;
        $this->messageManager = $messageManager;
    }

    /**
     * Plugin AFTER sobre getList()
     *
     * Permite modificar los métodos de pago que Magento
     * ya calculó antes de enviarlos al checkout.
     *
     * @param mixed $subject
     * @param array<mixed> $result 
     * @param int $cartId
     * @return array<mixed> 
     */
    public function afterGetList(
        $subject,
        array $result,
        int $cartId
    ): array {
        file_put_contents(
            BP . '/var/log/payment_restriction.log',
            "PLUGIN RUNNING\n", 
            FILE_APPEND);

        $quote = $this->quoteRepository->get($cartId);

        //Calcula métodos permitidos según productos
        $allowedMethods = $this->restrictionService
            ->getAllowedMethods($quote->getAllItems());

        file_put_contents(
            BP . '/var/log/payment_restriction.log',
            "Allowed: " . implode(',', $allowedMethods) . "\n",
            FILE_APPEND
        );
        if (empty($allowedMethods)) {

            file_put_contents(
                BP . '/var/log/payment_restriction.log',
                "NO METHODS ALLOWED\n",
                FILE_APPEND
            );
            $this->messageManager->addErrorMessage(
                __('Algunos productos de tu carrito son incompatibles en el método de pago. Modifica tu carrito para continuar')
            );
            
            return [];
            
        }
        //Filtra métodos incompatibles
        foreach ($result as $key => $method) {
            
            $code = $method->getCode();

            file_put_contents(
                BP . '/var/log/payment_restriction.log',
                "Magento method: " . $code . "\n",
                FILE_APPEND
            );

            if (!in_array($code, $allowedMethods)) {
                unset($result[$key]);
            }
        }

        return array_values($result);
    }
}