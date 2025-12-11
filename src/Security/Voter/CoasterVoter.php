<?php

namespace App\Security\Voter;

use App\Entity\Coaster;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Authorization\AccessDecisionManagerInterface;
use Symfony\Component\Security\Core\Authorization\Voter\Voter;
use Symfony\Component\Security\Core\User\UserInterface;

final class CoasterVoter extends Voter
{
    public const EDIT = 'POST_EDIT';
    public const VIEW = 'POST_VIEW';

    public function __construct(
        private readonly AccessDecisionManagerInterface $accessDecisionManager,
    ) {}

    /*
        // < PHP 8.1
        private AccessDecisionManagerInterface $accessDecisionManager; 

        public function __construct(AccessDecisionManagerInterface $accessDecisionManager) 
        {
            $this->accessDecisionManager = $accessDecisionManager;
        }
    */

    protected function supports(string $attribute, mixed $subject): bool
    {
        // replace with your own logic
        // https://symfony.com/doc/current/security/voters.html
        return in_array($attribute, [self::EDIT, self::VIEW])
            && $subject instanceof Coaster;
    }

    /**
     * @param Coaster $subject
     */
    protected function voteOnAttribute(string $attribute, mixed $subject, TokenInterface $token): bool
    {
        if ($this->accessDecisionManager->decide($token, ['ROLE_ADMIN'])) {
            return true;
        }

        $user = $token->getUser();
        // if the user is anonymous, do not grant access
        // ... (check conditions and return true to grant permission) ...
        switch ($attribute) {
            case self::EDIT:
                if (!$user instanceof UserInterface) {
                    return false;
                }
                
                // Seulement si l'utilisateur est l'auteur de la fiche Coaster
                return $user === $subject->getAuthor();

            case self::VIEW:
                // logic to determine if the user can VIEW
                // return true or false
                break;
        }

        return false;
    }
}
