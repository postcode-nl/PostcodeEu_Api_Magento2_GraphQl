<?php

namespace PostcodeEu\AddressValidationGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use PostcodeEu\AddressValidation\Helper\ApiClientHelper;

class ValidatedAddress implements ResolverInterface
{
    /**
     * @var ApiClientHelper
     */
    protected $_apiClientHelper;

    /**
     * @var ApiResultErrorHandler
     */
    protected $_apiResultErrorHandler;

    /**
     * @param ApiClientHelper $apiClientHelper
     * @param ApiResultErrorHandler $apiResultErrorHandler
     */
    public function __construct(
        ApiClientHelper $apiClientHelper,
        ApiResultErrorHandler $apiResultErrorHandler
    ) {
        $this->_apiClientHelper = $apiClientHelper;
        $this->_apiResultErrorHandler = $apiResultErrorHandler;
    }

    /**
     * @inheritdoc
     */
    public function resolve(
        Field $field,
        $context,
        ResolveInfo $info,
        ?array $value = null,
        ?array $args = null
    ): array {
        $result = $this->_apiClientHelper->validateAddress(
            $args['country'],
            $args['postcode'] ?? null,
            $args['locality'] ?? null,
            $args['street'] ?? null,
            $args['building'] ?? null,
            $args['region'] ?? null,
            $args['streetAndBuilding'] ?? null
        );

        $this->_apiResultErrorHandler->throwIfError($result);

        return $result;
    }
}
