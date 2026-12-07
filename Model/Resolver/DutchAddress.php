<?php

namespace PostcodeEu\AddressValidationGraphQl\Model\Resolver;

use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use PostcodeEu\AddressValidation\Helper\ApiClientHelper;

class DutchAddress implements ResolverInterface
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
        $result = $this->_apiClientHelper->getNlAddress($args['postcode'], $args['houseNumber']);
        $this->_apiResultErrorHandler->throwIfError($result);

        return $result;
    }
}
