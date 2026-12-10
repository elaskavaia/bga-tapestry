<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/Stubs/GameUT.php";

/** BGA #249074: FUTURISTS (adjustments 8/9) "advance on up to two different tracks by exactly 4 spaces". */
final class Bug249074Test extends TestCase {
    const PLAYER = 1;

    private GameUT $game;
    private array $tokens = [];

    protected function setUp(): void {
        $this->game = new GameUT();
        $this->game->init();
        $this->game->setGameStateValue("cube_choice", -1);
        foreach ([TRACK_EXPLORATION, TRACK_SCIENCE, TRACK_MILITARY, TRACK_TECHNOLOGY] as $track) {
            $this->tokens[$track] = (int) $this->game->addCubeAt(self::PLAYER, "tech_spot_{$track}_0");
        }
        $this->game->setGameStateValue("variant_adjustments", 9);
        $this->game->doAdjustMaterial(2, 9);
        $this->game->giveCiv(self::PLAYER, CIV_FUTURISTS);
        $this->game->getCivilizationInstance(CIV_FUTURISTS, true)->setupCiv(self::PLAYER, "start");
    }

    private function jump(int $ben, int $spot): void {
        $this->game->gamestate->jumpToState(19);
        $this->game->action_choose_benefit($ben, $spot);
        $this->game->gamestate->jumpToState(18);
        $this->game->resolveBenefit($ben, self::PLAYER);
        $this->game->benefitCashed($this->game->getCurrentBenefit(BE_SPOT));
    }

    /** Pins buggy behavior for BGA #249074: flip to expect a rejection (or military at 4) when the fix lands. */
    function testSameTrackJumpedTwice() {
        $this->jump(153, 4);
        $this->game->resolveBenefit(601, self::PLAYER);
        $this->game->benefitCashed($this->game->getCurrentBenefit(601));
        $this->jump(153, 8);

        $this->assertEquals("tech_spot_3_8", $this->game->structureLocation($this->tokens[TRACK_MILITARY]));
    }
}
