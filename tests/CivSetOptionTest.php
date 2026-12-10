<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

require_once __DIR__ . "/Stubs/GameUT.php";

/**
 * The Civilization Set option (140, "expansion_civ") is a bit mask of expansions; the civ deck takes every civ
 * whose expansion bit is set.
 */
final class CivSetOptionTest extends TestCase {
    private function deckByExpansion(int $set, bool $automa = false): array {
        $game = new GameUT();
        $game->init();
        $game->doAdjustMaterial(2, 9);
        $game->setGameStateValue("expansion_civ", $set);
        $cards = (new ReflectionMethod($game, "collectCivDeckCards"))->invoke($game, $automa);
        $counts = [];
        foreach ($cards as $card) {
            $exp = $game->civilizations[$card["type_arg"]]["exp"] ?? "BA";
            $counts[$exp] = ($counts[$exp] ?? 0) + 1;
        }
        ksort($counts);
        return $counts;
    }

    function testAllSetsTakeEveryExpansion() {
        $this->assertEquals(["AA" => 5, "BA" => 16, "FF" => 10, "PP" => 10], $this->deckByExpansion(15));
    }

    function testAllSetsIsTheOriginalSetsPlusFantasiesAndFutures() {
        $all = $this->deckByExpansion(15, true);
        $original = $this->deckByExpansion(7, true);
        $original["FF"] = $this->deckByExpansion(8, true)["FF"];
        ksort($original);
        $this->assertEquals($original, $all);
    }
}
