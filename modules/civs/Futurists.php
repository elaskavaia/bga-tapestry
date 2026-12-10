<?php

declare(strict_types=1);

class Futurists extends AbsCivilization {
    public function __construct(object $game) {
        parent::__construct(CIV_FUTURISTS, $game);
    }

    function setupCiv(int $player_id, string $start) {
        $civ = $this->civ;
        $reason = reason_civ($civ);
        $tokens = [];
        if ($this->game->isAdjustments4or8()) {
            // two picks of one "or": each pick drops its track from the next, so the tracks differ
            $this->game->queueBenefitNormal(["or" => [151, 152, 153, 154, BE_DECLINE]], $player_id, $reason, 2);
            $this->game->queueBenefitNormal(BE_CONFIRM, $player_id, $reason);
        } else {
            // Need to advance tokens 4 spaces
            $this->game->queueBenefitNormal([151, 152, 153, 154], $player_id, $reason);
        }
        return array('tokens' => $tokens, 'outposts' => []);
    }
}
