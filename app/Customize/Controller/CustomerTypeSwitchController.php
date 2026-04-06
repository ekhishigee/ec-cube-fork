<?php

declare(strict_types=1);

namespace Customize\Controller;

use Customize\Common\CustomerType;
use Customize\Service\CustomerTypeContext;
use Eccube\Controller\AbstractController;
use Eccube\Entity\Customer;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class CustomerTypeSwitchController extends AbstractController
{
    /**
     * @Route("/customer-type/switch", name="customer_type_switch", methods={"POST"})
     */
    public function switch(Request $request, CustomerTypeContext $customerTypeContext): RedirectResponse
    {
        $token = (string) $request->request->get('_token');
        if (!$this->isCsrfTokenValid('customer_type_switch', $token)) {
            throw $this->createAccessDeniedException();
        }

        $type = (string) $request->request->get('customer_type', CustomerType::INDIVIDUAL);
        if (!CustomerType::isValid($type)) {
            $type = CustomerType::INDIVIDUAL;
        }

        $Customer = $this->getUser();
        if ($Customer instanceof Customer) {
            $customerTypeContext->setType($type, $Customer);
            $this->entityManager->flush();
        } else {
            $customerTypeContext->setType($type);
        }

        $redirectUrl = $request->headers->get('referer');
        if (!$redirectUrl) {
            return $this->redirectToRoute('homepage');
        }

        $host = (string) $request->getSchemeAndHttpHost();
        if (strpos($redirectUrl, $host) !== 0 && strpos($redirectUrl, '/') !== 0) {
            return $this->redirectToRoute('homepage');
        }

        return $this->redirect($redirectUrl);
    }
}

