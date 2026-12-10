<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/Stubs/MapUT.php";

/**
 * Studio error 804617, BGA #258818 / #259708: solo game, the Automa conquers and topples the human,
 * the human traps, then the human is offered an "or" die choice owned by the Automa and
 * action_choose_benefit fails with "Wrong player 1 for benefit choice".
 *
 * The Automa conquer never resets conquer_bonus, so a value left by the human's last conquer
 * (benefit 73, both dice if toppled) makes effect_endOfConquer give the Automa both dice, read
 * from the human's stale roll; a PSIONICS sampled die still holds two faces, hence a choose-one.
 */
final class Bug258818Test extends TestCase {
    const HUMAN = MapUT::OWNER;

    function testAutomaConquerReusesHumansConquerBonusAndSampledDie() {
        $game = new MapUT(1);
        $game->init();
        $game->doAdjustMaterial(1, 9);
        $game->addOutpostAt(self::HUMAN, "2_0");
        $game->giveOutposts(PLAYER_AUTOMA, 1);
        $trap = $game->addCard(CARD_TAPESTRY, "hand", self::HUMAN, 42);

        // left over from the human's own earlier Military conquer with a PSIONICS sample
        $game->setGameStateValue("conquer_bonus", 1);
        $game->setConquerDieFaces("red", [0, 1]);

        $game->effect_conquer(PLAYER_AUTOMA, "2_0", ["2_0"], false, null, reason("be", 21));
        $game->clearCurrentBenefit(140);
        $game->effect_trap($trap, self::HUMAN);
        $game->clearCurrentBenefit(BE_ANYRES);
        $game->effect_endOfConquer(PLAYER_AUTOMA);

        // pins the buggy behaviour: when fixed the Automa gets no "or" row and these flip
        $or = array_values(array_filter($game->benefitQueue(), fn($row) => str_starts_with($row["benefit_category"], "o")));
        $this->assertCount(1, $or, toJson($game->benefitQueue()));
        $this->assertEquals(PLAYER_AUTOMA, (int) $or[0]["benefit_player_id"]);
        $this->assertEquals(self::HUMAN, (int) $game->getActivePlayerId());
    }
}
